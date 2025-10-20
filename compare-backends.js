/**
 * Compare Node.js vs PHP Backend Responses
 * Kiểm tra xem 2 backend có trả về giống nhau không
 * Meo meo! 🐱
 */

const http = require('http');

// Colors for console
const colors = {
  reset: '\x1b[0m',
  green: '\x1b[32m',
  red: '\x1b[31m',
  yellow: '\x1b[33m',
  blue: '\x1b[34m',
  cyan: '\x1b[36m',
};

// Test endpoints
const endpoints = [
  { path: '/api/products?limit=5', method: 'GET', name: 'Get Products' },
  { path: '/api/categories', method: 'GET', name: 'Get Categories' },
  { path: '/api/auth/verify', method: 'GET', name: 'Verify Token (should fail)' },
];

// Make HTTP request
function makeRequest(host, port, path, method = 'GET') {
  return new Promise((resolve, reject) => {
    const options = {
      hostname: host,
      port: port,
      path: path,
      method: method,
      headers: {
        'Content-Type': 'application/json',
      },
    };

    const req = http.request(options, (res) => {
      let data = '';

      res.on('data', (chunk) => {
        data += chunk;
      });

      res.on('end', () => {
        try {
          resolve({
            statusCode: res.statusCode,
            headers: res.headers,
            body: JSON.parse(data),
          });
        } catch (e) {
          resolve({
            statusCode: res.statusCode,
            headers: res.headers,
            body: data,
          });
        }
      });
    });

    req.on('error', (error) => {
      reject(error);
    });

    req.setTimeout(5000, () => {
      req.destroy();
      reject(new Error('Request timeout'));
    });

    req.end();
  });
}

// Compare two objects
function compareObjects(obj1, obj2, path = '') {
  const differences = [];

  // Check if both are objects
  if (typeof obj1 !== typeof obj2) {
    differences.push({
      path: path || 'root',
      node: obj1,
      php: obj2,
      reason: 'Different types',
    });
    return differences;
  }

  // If not objects, compare directly
  if (typeof obj1 !== 'object' || obj1 === null || obj2 === null) {
    if (obj1 !== obj2) {
      differences.push({
        path: path || 'root',
        node: obj1,
        php: obj2,
        reason: 'Different values',
      });
    }
    return differences;
  }

  // Compare object keys
  const keys1 = Object.keys(obj1);
  const keys2 = Object.keys(obj2);

  const allKeys = new Set([...keys1, ...keys2]);

  for (const key of allKeys) {
    const newPath = path ? `${path}.${key}` : key;

    if (!(key in obj1)) {
      differences.push({
        path: newPath,
        node: undefined,
        php: obj2[key],
        reason: 'Missing in Node.js',
      });
    } else if (!(key in obj2)) {
      differences.push({
        path: newPath,
        node: obj1[key],
        php: undefined,
        reason: 'Missing in PHP',
      });
    } else {
      // Recursively compare
      const subDiff = compareObjects(obj1[key], obj2[key], newPath);
      differences.push(...subDiff);
    }
  }

  return differences;
}

// Test single endpoint
async function testEndpoint(endpoint) {
  console.log(`\n${colors.cyan}Testing: ${endpoint.name}${colors.reset}`);
  console.log(`${colors.blue}${endpoint.method} ${endpoint.path}${colors.reset}`);
  console.log('─'.repeat(60));

  try {
    // Request to Node.js
    const nodeResponse = await makeRequest('localhost', 3000, endpoint.path, endpoint.method);
    console.log(`${colors.green}✓${colors.reset} Node.js: Status ${nodeResponse.statusCode}`);

    // Request to PHP
    const phpResponse = await makeRequest('localhost', 8000, endpoint.path, endpoint.method);
    console.log(`${colors.green}✓${colors.reset} PHP: Status ${phpResponse.statusCode}`);

    // Compare status codes
    if (nodeResponse.statusCode !== phpResponse.statusCode) {
      console.log(`${colors.red}✗ Status codes differ!${colors.reset}`);
      console.log(`  Node.js: ${nodeResponse.statusCode}`);
      console.log(`  PHP: ${phpResponse.statusCode}`);
      return false;
    }

    // Compare response bodies
    const differences = compareObjects(nodeResponse.body, phpResponse.body);

    if (differences.length === 0) {
      console.log(`${colors.green}✓ Responses are identical!${colors.reset}`);
      return true;
    } else {
      console.log(`${colors.yellow}⚠ Found ${differences.length} difference(s):${colors.reset}`);
      differences.slice(0, 5).forEach((diff) => {
        console.log(`  Path: ${diff.path}`);
        console.log(`    Node.js: ${JSON.stringify(diff.node)}`);
        console.log(`    PHP: ${JSON.stringify(diff.php)}`);
        console.log(`    Reason: ${diff.reason}`);
      });
      if (differences.length > 5) {
        console.log(`  ... and ${differences.length - 5} more`);
      }
      return false;
    }
  } catch (error) {
    console.log(`${colors.red}✗ Error: ${error.message}${colors.reset}`);
    return false;
  }
}

// Main function
async function main() {
  console.log('═'.repeat(60));
  console.log(`${colors.cyan}  BACKEND COMPARISON TEST${colors.reset}`);
  console.log(`${colors.cyan}  Node.js (port 3000) vs PHP (port 8000)${colors.reset}`);
  console.log('═'.repeat(60));

  // Check if both backends are running
  console.log('\nChecking backends...');

  try {
    await makeRequest('localhost', 3000, '/api/products?limit=1');
    console.log(`${colors.green}✓${colors.reset} Node.js backend is running`);
  } catch (error) {
    console.log(`${colors.red}✗ Node.js backend is NOT running!${colors.reset}`);
    console.log('  Please start: cd backend && npm run dev');
    process.exit(1);
  }

  try {
    await makeRequest('localhost', 8000, '/api/products?limit=1');
    console.log(`${colors.green}✓${colors.reset} PHP backend is running`);
  } catch (error) {
    console.log(`${colors.red}✗ PHP backend is NOT running!${colors.reset}`);
    console.log('  Please start: cd backend_php && php -S localhost:8000');
    process.exit(1);
  }

  // Test all endpoints
  const results = [];
  for (const endpoint of endpoints) {
    const result = await testEndpoint(endpoint);
    results.push({ endpoint: endpoint.name, passed: result });
  }

  // Summary
  console.log('\n' + '═'.repeat(60));
  console.log(`${colors.cyan}  SUMMARY${colors.reset}`);
  console.log('═'.repeat(60));

  const passed = results.filter((r) => r.passed).length;
  const total = results.length;

  results.forEach((result) => {
    const icon = result.passed ? `${colors.green}✓${colors.reset}` : `${colors.red}✗${colors.reset}`;
    console.log(`${icon} ${result.endpoint}`);
  });

  console.log('\n' + '─'.repeat(60));
  console.log(`Total: ${passed}/${total} tests passed`);

  if (passed === total) {
    console.log(`${colors.green}🎉 All tests passed! Backends are compatible!${colors.reset}`);
  } else {
    console.log(`${colors.yellow}⚠ Some tests failed. Check differences above.${colors.reset}`);
  }

  console.log('═'.repeat(60));
}

// Run
main().catch((error) => {
  console.error(`${colors.red}Fatal error: ${error.message}${colors.reset}`);
  process.exit(1);
});

