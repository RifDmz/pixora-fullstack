import 'package:flutter/material.dart';
import '../core/app_theme.dart';
import '../widgets/app_logo.dart';

class AboutScreen extends StatelessWidget {
  const AboutScreen({super.key});

  @override
  Widget build(BuildContext context) {
    const steps = [
      ('Pesan', 'Pilih paket dan kirim detail produk.'),
      ('Pembayaran', 'Bayar sesuai invoice, lalu konfirmasi melalui WhatsApp.'),
      ('Kirim Produk', 'Koordinasikan pengiriman produk dengan tim Pixora.'),
      ('Sesi Foto', 'Produk dipotret sesuai paket yang dipilih.'),
      ('Hasil', 'Tautan hasil ditampilkan saat proyek selesai.'),
    ];

    return Scaffold(
      appBar: AppBar(title: const Text('Tentang Kami')),
      body: ListView(
        padding: const EdgeInsets.all(22),
        children: [
          const Center(child: AppLogo()),
          const SizedBox(height: 20),
          Text('Pixora Studio', textAlign: TextAlign.center, style: Theme.of(context).textTheme.headlineMedium),
          const SizedBox(height: 18),
          const Card(
            child: Padding(
              padding: EdgeInsets.all(20),
              child: Text(
                'Layanan fotografi produk profesional di Purwokerto. Kami membantu produk lokal UMKM tampil lebih premium, kredibel, dan berdaya saing melalui visual yang konsisten.',
                textAlign: TextAlign.center,
                style: TextStyle(height: 1.6, fontStyle: FontStyle.italic),
              ),
            ),
          ),
          const SizedBox(height: 24),
          const Text('Alur Kerja', style: TextStyle(color: AppColors.primary, fontWeight: FontWeight.w900, letterSpacing: 1)),
          const SizedBox(height: 12),
          ...steps.indexed.map((entry) {
            final index = entry.$1;
            final step = entry.$2;
            return ListTile(
              contentPadding: const EdgeInsets.symmetric(vertical: 4),
              leading: CircleAvatar(
                backgroundColor: AppColors.primary,
                foregroundColor: Colors.black,
                child: Text('${index + 1}', style: const TextStyle(fontWeight: FontWeight.w900)),
              ),
              title: Text(step.$1, style: const TextStyle(fontWeight: FontWeight.w800)),
              subtitle: Text(step.$2),
            );
          }),
          const SizedBox(height: 20),
          const Card(
            child: ListTile(
              leading: Icon(Icons.location_on_rounded, color: AppColors.primary),
              title: Text('Purwokerto, Jawa Tengah'),
              subtitle: Text('Studio fisik tersedia'),
            ),
          ),
        ],
      ),
    );
  }
}
