import 'package:flutter/material.dart';
import '../core/app_theme.dart';
import '../core/formatters.dart';
import '../models/studio_order.dart';
import '../services/pixora_repository.dart';
import 'order_detail_screen.dart';

class OrdersScreen extends StatefulWidget {
  const OrdersScreen({super.key, required this.repository});
  final PixoraRepository repository;

  @override
  State<OrdersScreen> createState() => _OrdersScreenState();
}

class _OrdersScreenState extends State<OrdersScreen> {
  late Future<List<StudioOrder>> _future;

  @override
  void initState() {
    super.initState();
    _future = widget.repository.orders();
  }

  Future<void> _refresh() async {
    setState(() => _future = widget.repository.orders());
    await _future;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Riwayat Pesanan')),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: FutureBuilder<List<StudioOrder>>(
          future: _future,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snapshot.hasError) {
              return ListView(
                children: const [
                  SizedBox(height: 180),
                  Center(child: Text('Pesanan gagal dimuat. Tarik ke bawah untuk mencoba lagi.')),
                ],
              );
            }
            final orders = snapshot.data ?? const [];
            if (orders.isEmpty) {
              return ListView(
                children: const [
                  SizedBox(height: 180),
                  Icon(Icons.inventory_2_outlined, size: 56, color: AppColors.primary),
                  SizedBox(height: 12),
                  Center(child: Text('Belum ada pesanan.')),
                ],
              );
            }
            return ListView.separated(
              padding: const EdgeInsets.all(20),
              itemCount: orders.length,
              separatorBuilder: (_, __) => const SizedBox(height: 12),
              itemBuilder: (context, index) {
                final order = orders[index];
                return Card(
                  child: InkWell(
                    borderRadius: BorderRadius.circular(20),
                    onTap: () async {
                      await Navigator.of(context).push(
                        MaterialPageRoute(
                          builder: (_) => OrderDetailScreen(
                            repository: widget.repository,
                            orderId: order.id,
                          ),
                        ),
                      );
                      _refresh();
                    },
                    child: Padding(
                      padding: const EdgeInsets.all(18),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            children: [
                              Expanded(
                                child: Text(
                                  order.packageName,
                                  style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 17),
                                ),
                              ),
                              _StatusChip(label: order.progressStatus),
                            ],
                          ),
                          const SizedBox(height: 10),
                          Text('Pesanan #${order.id} • ${formatDateTime(order.orderedAt)}'),
                          const SizedBox(height: 10),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(order.paymentStatus),
                              Text(
                                formatRupiah(order.price),
                                style: const TextStyle(color: AppColors.primary, fontWeight: FontWeight.w900),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            );
          },
        ),
      ),
    );
  }
}

class _StatusChip extends StatelessWidget {
  const _StatusChip({required this.label});
  final String label;

  @override
  Widget build(BuildContext context) {
    final normalized = label.toLowerCase();
    final color = normalized.contains('complete') || normalized.contains('selesai')
        ? AppColors.success
        : normalized.contains('progres')
            ? AppColors.warning
            : AppColors.primary;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: color.withOpacity(0.12),
        borderRadius: BorderRadius.circular(999),
        border: Border.all(color: color.withOpacity(0.5)),
      ),
      child: Text(label, style: TextStyle(color: color, fontWeight: FontWeight.w700, fontSize: 11)),
    );
  }
}
