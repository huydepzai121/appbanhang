import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/category_provider.dart';
import '../models/category.dart';

class ProductFilterBottomSheet extends StatefulWidget {
  final Map<String, dynamic>? currentFilters;

  const ProductFilterBottomSheet({super.key, this.currentFilters});

  @override
  State<ProductFilterBottomSheet> createState() => _ProductFilterBottomSheetState();
}

class _ProductFilterBottomSheetState extends State<ProductFilterBottomSheet> {
  RangeValues _priceRange = const RangeValues(0, 50000000);
  int? _selectedCategoryId;
  String? _selectedBrand;

  final List<String> _brands = [
    'Apple',
    'Samsung',
    'Xiaomi',
    'Oppo',
    'Vivo',
    'Realme',
    'Nokia',
    'Huawei',
  ];

  @override
  void initState() {
    super.initState();
    if (widget.currentFilters != null) {
      _priceRange = RangeValues(
        widget.currentFilters!['minPrice']?.toDouble() ?? 0,
        widget.currentFilters!['maxPrice']?.toDouble() ?? 50000000,
      );
      _selectedCategoryId = widget.currentFilters!['categoryId'];
      _selectedBrand = widget.currentFilters!['brand'];
    }
  }

  String _formatPrice(double price) {
    return '${(price / 1000000).toStringAsFixed(0)}tr';
  }

  void _applyFilters() {
    final filters = <String, dynamic>{
      'minPrice': _priceRange.start,
      'maxPrice': _priceRange.end,
      if (_selectedCategoryId != null) 'categoryId': _selectedCategoryId,
      if (_selectedBrand != null) 'brand': _selectedBrand,
    };
    Navigator.pop(context, filters);
  }

  void _resetFilters() {
    setState(() {
      _priceRange = const RangeValues(0, 50000000);
      _selectedCategoryId = null;
      _selectedBrand = null;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // Header
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              border: Border(
                bottom: BorderSide(color: Colors.grey.shade300),
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Bộ lọc sản phẩm',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                TextButton(
                  onPressed: _resetFilters,
                  child: const Text('Xóa lọc'),
                ),
              ],
            ),
          ),

          // Filter content
          Flexible(
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Price range
                  const Text(
                    'Khoảng giá',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 8),
                  RangeSlider(
                    values: _priceRange,
                    min: 0,
                    max: 50000000,
                    divisions: 100,
                    labels: RangeLabels(
                      _formatPrice(_priceRange.start),
                      _formatPrice(_priceRange.end),
                    ),
                    onChanged: (RangeValues values) {
                      setState(() {
                        _priceRange = values;
                      });
                    },
                  ),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        'Từ: ${_formatPrice(_priceRange.start)}',
                        style: TextStyle(color: Colors.grey.shade700),
                      ),
                      Text(
                        'Đến: ${_formatPrice(_priceRange.end)}',
                        style: TextStyle(color: Colors.grey.shade700),
                      ),
                    ],
                  ),

                  const SizedBox(height: 24),

                  // Category
                  const Text(
                    'Danh mục',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Consumer<CategoryProvider>(
                    builder: (context, categoryProvider, child) {
                      if (categoryProvider.categories.isEmpty) {
                        categoryProvider.fetchCategories();
                        return const Center(child: CircularProgressIndicator());
                      }

                      return Wrap(
                        spacing: 8,
                        runSpacing: 8,
                        children: [
                          ChoiceChip(
                            label: const Text('Tất cả'),
                            selected: _selectedCategoryId == null,
                            onSelected: (selected) {
                              setState(() {
                                _selectedCategoryId = null;
                              });
                            },
                          ),
                          ...categoryProvider.categories.map((category) {
                            return ChoiceChip(
                              label: Text(category.name),
                              selected: _selectedCategoryId == category.id,
                              onSelected: (selected) {
                                setState(() {
                                  _selectedCategoryId = selected ? category.id : null;
                                });
                              },
                            );
                          }),
                        ],
                      );
                    },
                  ),

                  const SizedBox(height: 24),

                  // Brand
                  const Text(
                    'Thương hiệu',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 12),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: [
                      ChoiceChip(
                        label: const Text('Tất cả'),
                        selected: _selectedBrand == null,
                        onSelected: (selected) {
                          setState(() {
                            _selectedBrand = null;
                          });
                        },
                      ),
                      ..._brands.map((brand) {
                        return ChoiceChip(
                          label: Text(brand),
                          selected: _selectedBrand == brand,
                          onSelected: (selected) {
                            setState(() {
                              _selectedBrand = selected ? brand : null;
                            });
                          },
                        );
                      }),
                    ],
                  ),

                  const SizedBox(height: 16),
                ],
              ),
            ),
          ),

          // Apply button
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white,
              boxShadow: [
                BoxShadow(
                  color: Colors.grey.shade300,
                  blurRadius: 4,
                  offset: const Offset(0, -2),
                ),
              ],
            ),
            child: SafeArea(
              child: SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _applyFilters,
                  child: const Text(
                    'Áp dụng bộ lọc',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
