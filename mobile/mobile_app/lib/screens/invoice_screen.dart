import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';
import '../core/app_theme.dart';
import '../core/formatters.dart';
import '../models/invoice_data.dart';
import '../services/pixora_repository.dart';
import '../widgets/primary_button.dart';

class InvoiceScreen extends StatelessWidget {
  const InvoiceScreen({super.key, required this.repository, required this.orderId});
  final PixoraRepository repository;
  final int orderId;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Invoice Pembayaran')),
      body: FutureBuilder<InvoiceData>(
        future: repository.invoice(orderId),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snapshot.hasError || !snapshot.hasData) {
            return const Center(child: Text('Invoice gagal dimuat.'));
          }
          final data = snapshot.data!;
          return ListView(
            padding: const EdgeInsets.all(22),
            children: [
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(22),
                  child: Column(
                    children: [
                      const Icon(Icons.receipt_long_rounded, color: AppColors.primary, size: 48),
                      const SizedBox(height: 10),
                      Text('INVOICE PIXORA', style: Theme.of(context).textTheme.titleLarge),
                      Text('ID Pesanan #${data.order.id}'),
                      const Divider(height: 34),
                      _row('Paket', data.order.packageName),
                      _row('Metode bayar', data.order.paymentMethod),
                      _row('Status', data.order.paymentStatus),
                      const Divider(height: 34),
                      const Text('TOTAL PEMBAYARAN'),
                      const SizedBox(height: 8),
                      Text(
                        formatRupiah(data.order.price),
                        style: const TextStyle(color: AppColors.primary, fontSize: 30, fontWeight: FontWeight.w900),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 16),
              Card(
                child: ListTile(
                  leading: const CircleAvatar(
                    backgroundColor: AppColors.primarySoft,
                    child: Icon(Icons.account_balance_rounded, color: AppColors.primary),
                  ),
                  title: Text('Bank ${data.bankName} – ${data.accountNumber}'),
                  subtitle: Text('a/n ${data.accountHolder}'),
                ),
              ),
              const SizedBox(height: 16),
              const Card(
                child: Padding(
                  padding: EdgeInsets.all(18),
                  child: Text(
                    'Lakukan pembayaran sesuai nominal invoice. Konfirmasi pembayaran tetap melalui WhatsApp, sama seperti alur website saat ini.',
                    style: TextStyle(height: 1.5),
                  ),
                ),
              ),
              const SizedBox(height: 20),
              PrimaryButton(
                label: 'Konfirmasi via WhatsApp',
                icon: Icons.chat_rounded,
                onPressed: () async {
                  final uri = Uri.parse(data.confirmationWhatsappUrl);
                  if (!await launchUrl(uri, mode: LaunchMode.externalApplication) && context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('WhatsApp tidak dapat dibuka.')),
                    );
                  }
                },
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
        children: [
          Expanded(child: Text(label)),
          Flexible(child: Text(value, textAlign: TextAlign.right, style: const TextStyle(fontWeight: FontWeight.w800))),
        ],
      ),
    );
  }
}
