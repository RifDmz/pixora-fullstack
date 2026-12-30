import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';
import '../core/app_theme.dart';
import '../core/formatters.dart';
import '../models/studio_order.dart';
import '../services/pixora_repository.dart';
import '../widgets/primary_button.dart';
import 'invoice_screen.dart';

class OrderDetailScreen extends StatelessWidget {
  const OrderDetailScreen({super.key, required this.repository, required this.orderId});
  final PixoraRepository repository;
  final int orderId;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Detail Pesanan #$orderId')),
      body: FutureBuilder<StudioOrder>(
        future: repository.order(orderId),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snapshot.hasError || !snapshot.hasData) {
            return const Center(child: Text('Detail pesanan gagal dimuat.'));
          }
          final order = snapshot.data!;
          return ListView(
            padding: const EdgeInsets.all(20),
            children: [
              Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  color: AppColors.primarySoft,
                  borderRadius: BorderRadius.circular(18),
                  border: Border.all(color: const Color(0xFF6D321D)),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.timelapse_rounded, color: AppColors.primary, size: 34),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('Status Pengerjaan', style: TextStyle(color: AppColors.muted)),
                          Text(order.progressStatus, style: const TextStyle(fontWeight: FontWeight.w900, fontSize: 18)),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 16),
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(order.packageName, style: Theme.of(context).textTheme.titleLarge),
                      const SizedBox(height: 8),
                      Text(order.description),
                      const Divider(height: 32),
                      _row('Tanggal pesanan', formatDateTime(order.orderedAt)),
                      _row('Durasi paket', order.packageDuration ?? '-'),
                      _row('Metode bayar', order.paymentMethod),
                      _row('Status pembayaran', order.paymentStatus),
                      _row('Total', formatRupiah(order.price)),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 16),
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Informasi Kontak', style: TextStyle(fontWeight: FontWeight.w800, fontSize: 17)),
                      const SizedBox(height: 14),
                      _row('Email', order.contactEmail.isEmpty ? '-' : order.contactEmail),
                      _row('WhatsApp', order.whatsapp.isEmpty ? '-' : order.whatsapp),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 20),
              if ((order.resultLink ?? '').isNotEmpty)
                PrimaryButton(
                  label: 'Buka Hasil Foto',
                  icon: Icons.open_in_new_rounded,
                  onPressed: () async {
                    final uri = Uri.parse(order.resultLink!);
                    await launchUrl(uri, mode: LaunchMode.externalApplication);
                  },
                )
              else
                PrimaryButton(
                  label: 'Lihat Invoice',
                  icon: Icons.receipt_long_rounded,
                  onPressed: () => Navigator.of(context).push(
                    MaterialPageRoute(
                      builder: (_) => InvoiceScreen(repository: repository, orderId: order.id),
                    ),
                  ),
                ),
            ],
          );
        },
      ),
    );
  }

  Widget _row(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 7),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(child: Text(label)),
          Expanded(child: Text(value, textAlign: TextAlign.right, style: const TextStyle(fontWeight: FontWeight.w700))),
        ],
      ),
    );
  }
}
