import 'package:flutter/material.dart';

class NotificationsScreen extends StatefulWidget {
  const NotificationsScreen({super.key});

  @override
  State<NotificationsScreen> createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  // Mock notifications data
  final List<Map<String, dynamic>> _notifications = [
    {
      'id': 1,
      'title': 'Đơn hàng đã được xác nhận',
      'message': 'Đơn hàng #12345 của bạn đã được xác nhận và đang được chuẩn bị',
      'time': '2 giờ trước',
      'icon': Icons.check_circle,
      'iconColor': Colors.green,
      'isRead': false,
    },
    {
      'id': 2,
      'title': 'Khuyến mãi đặc biệt',
      'message': 'Giảm giá 20% cho tất cả sản phẩm iPhone. Áp dụng đến hết tuần này!',
      'time': '5 giờ trước',
      'icon': Icons.local_offer,
      'iconColor': Colors.orange,
      'isRead': false,
    },
    {
      'id': 3,
      'title': 'Đơn hàng đang giao',
      'message': 'Đơn hàng #12340 đang trên đường giao đến bạn',
      'time': '1 ngày trước',
      'icon': Icons.local_shipping,
      'iconColor': Colors.blue,
      'isRead': true,
    },
    {
      'id': 4,
      'title': 'Đơn hàng đã hoàn thành',
      'message': 'Đơn hàng #12335 đã được giao thành công. Cảm ơn bạn đã mua hàng!',
      'time': '2 ngày trước',
      'icon': Icons.done_all,
      'iconColor': Colors.green,
      'isRead': true,
    },
    {
      'id': 5,
      'title': 'Sản phẩm mới',
      'message': 'Samsung Galaxy S24 Ultra vừa ra mắt. Đặt hàng ngay!',
      'time': '3 ngày trước',
      'icon': Icons.new_releases,
      'iconColor': Colors.purple,
      'isRead': true,
    },
  ];

  void _markAsRead(int index) {
    setState(() {
      _notifications[index]['isRead'] = true;
    });
  }

  void _markAllAsRead() {
    setState(() {
      for (var notification in _notifications) {
        notification['isRead'] = true;
      }
    });
  }

  void _deleteNotification(int index) {
    setState(() {
      _notifications.removeAt(index);
    });
  }

  @override
  Widget build(BuildContext context) {
    final unreadCount = _notifications.where((n) => !n['isRead']).length;

    return Scaffold(
      appBar: AppBar(
        title: Text(
          'Thông báo${unreadCount > 0 ? ' ($unreadCount)' : ''}',
        ),
        actions: [
          if (unreadCount > 0)
            TextButton(
              onPressed: _markAllAsRead,
              child: const Text(
                'Đọc tất cả',
                style: TextStyle(color: Colors.white),
              ),
            ),
        ],
      ),
      body: _notifications.isEmpty
          ? _buildEmptyState()
          : ListView.separated(
              itemCount: _notifications.length,
              separatorBuilder: (context, index) => const Divider(height: 1),
              itemBuilder: (context, index) {
                final notification = _notifications[index];
                return _buildNotificationItem(notification, index);
              },
            ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.notifications_none, size: 64, color: Colors.grey.shade400),
          const SizedBox(height: 16),
          Text(
            'Không có thông báo',
            style: TextStyle(fontSize: 16, color: Colors.grey.shade600),
          ),
        ],
      ),
    );
  }

  Widget _buildNotificationItem(Map<String, dynamic> notification, int index) {
    final isRead = notification['isRead'] as bool;

    return Dismissible(
      key: Key(notification['id'].toString()),
      direction: DismissDirection.endToStart,
      background: Container(
        color: Colors.red,
        alignment: Alignment.centerRight,
        padding: const EdgeInsets.only(right: 16),
        child: const Icon(Icons.delete, color: Colors.white),
      ),
      confirmDismiss: (direction) async {
        return await showDialog(
          context: context,
          builder: (context) => AlertDialog(
            title: const Text('Xác nhận'),
            content: const Text('Bạn có chắc muốn xóa thông báo này?'),
            actions: [
              TextButton(
                onPressed: () => Navigator.pop(context, false),
                child: const Text('Hủy'),
              ),
              TextButton(
                onPressed: () => Navigator.pop(context, true),
                style: TextButton.styleFrom(foregroundColor: Colors.red),
                child: const Text('Xóa'),
              ),
            ],
          ),
        );
      },
      onDismissed: (direction) {
        _deleteNotification(index);
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Đã xóa thông báo')),
        );
      },
      child: ListTile(
        leading: Container(
          width: 48,
          height: 48,
          decoration: BoxDecoration(
            color: (notification['iconColor'] as Color).withOpacity(0.1),
            shape: BoxShape.circle,
          ),
          child: Icon(
            notification['icon'] as IconData,
            color: notification['iconColor'] as Color,
            size: 24,
          ),
        ),
        title: Text(
          notification['title'],
          style: TextStyle(
            fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
          ),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 4),
            Text(
              notification['message'],
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
              style: TextStyle(
                color: Colors.grey.shade700,
                fontSize: 13,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              notification['time'],
              style: TextStyle(
                color: Colors.grey.shade500,
                fontSize: 12,
              ),
            ),
          ],
        ),
        isThreeLine: true,
        trailing: !isRead
            ? Container(
                width: 8,
                height: 8,
                decoration: const BoxDecoration(
                  color: Colors.blue,
                  shape: BoxShape.circle,
                ),
              )
            : null,
        tileColor: isRead ? null : Colors.blue.shade50,
        onTap: () {
          if (!isRead) {
            _markAsRead(index);
          }
          _showNotificationDetail(notification);
        },
      ),
    );
  }

  void _showNotificationDetail(Map<String, dynamic> notification) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Row(
          children: [
            Icon(
              notification['icon'] as IconData,
              color: notification['iconColor'] as Color,
              size: 28,
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                notification['title'],
                style: const TextStyle(fontSize: 18),
              ),
            ),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              notification['message'],
              style: const TextStyle(fontSize: 14),
            ),
            const SizedBox(height: 12),
            Text(
              notification['time'],
              style: TextStyle(
                fontSize: 12,
                color: Colors.grey.shade600,
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Đóng'),
          ),
        ],
      ),
    );
  }
}
