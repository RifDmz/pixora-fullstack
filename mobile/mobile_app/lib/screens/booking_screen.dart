import 'package:flutter/material.dart';
import '../core/api_client.dart';
import '../core/app_theme.dart';
import '../core/formatters.dart';
import '../models/studio_package.dart';
import '../services/pixora_repository.dart';
import '../widgets/app_logo.dart';
import '../widgets/primary_button.dart';
import 'invoice_screen.dart';

class BookingScreen extends StatefulWidget {
  const BookingScreen({super.key, required this.repository});
  final PixoraRepository repository;

  @override
  State<BookingScreen> createState() => _BookingScreenState();
}

class _BookingScreenState extends State<BookingScreen> {
  late Future<List<StudioPackage>> _future;
  final _description = TextEditingController();
  StudioPackage? _selected;
  String _payment = 'Transfer Bank';
  bool _loading = false;

  @override
  void initState() {
    super.initState();
    _future = widget.repository.packages();
  }

  @override
  void dispose() {
    _description.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (_selected == null || _description.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pilih paket dan isi deskripsi produk.')),
      );
      return;
    }
    setState(() => _loading = true);
    try {
      final order = await widget.repository.createOrder(
        packageId: _selected!.id,
        description: _description.text.trim(),
        paymentMethod: _payment,
      );
      if (!mounted) return;
      _description.clear();
      Navigator.of(context).push(
        MaterialPageRoute(
          builder: (_) => InvoiceScreen(
            repository: widget.repository,
            orderId: order.id,
          ),
        ),
      );
    } on ApiException catch (error) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(error.message)),
        );
      }
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: FutureBuilder<List<StudioPackage>>(
        future: _future,
        builder: (context, snapshot) {
          return ListView(
            padding: const EdgeInsets.fromLTRB(20, 18, 20, 32),
            children: [
              const AppLogo(compact: true),
              const SizedBox(height: 24),
              Text('Pesan Foto Produk', style: Theme.of(context).textTheme.headlineMedium),
              const SizedBox(height: 6),
              const Text('Nama paket, harga, dan durasi diambil langsung dari database website.'),
              const SizedBox(height: 20),
              if (snapshot.connectionState == ConnectionState.waiting)
                const Center(child: Padding(padding: EdgeInsets.all(40), child: CircularProgressIndicator()))
              else if (snapshot.hasError)
                Card(
                  child: ListTile(
                    leading: const Icon(Icons.cloud_off, color: AppColors.primary),
                    title: const Text('Paket gagal dimuat'),
                    trailing: IconButton(
                      onPressed: () => setState(() => _future = widget.repository.packages()),
                      icon: const Icon(Icons.refresh),
                    ),
                  ),
                )
              else
                ...(snapshot.data ?? const <StudioPackage>[]).map((package) {
                  final selected = _selected?.id == package.id;
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: Card(
                      child: RadioListTile<int>(
                        value: package.id,
                        groupValue: _selected?.id,
                        onChanged: (_) => setState(() => _selected = package),
                        activeColor: AppColors.primary,
                        title: Text(package.name, style: const TextStyle(fontWeight: FontWeight.w800)),
                        subtitle: Text('${package.description}\nDurasi: ${package.duration}'),
                        secondary: Text(
                          formatRupiah(package.price),
                          style: TextStyle(
                            color: selected ? AppColors.primary : AppColors.text,
                            fontWeight: FontWeight.w900,
                          ),
                        ),
                      ),
                    ),
                  );
                }),
              const SizedBox(height: 8),
              TextField(
                controller: _description,
                minLines: 3,
                maxLines: 5,
                decoration: const InputDecoration(
                  labelText: 'Deskripsi produk',
                  hintText: 'Ceritakan produk yang akan difoto...',
                  alignLabelWithHint: true,
                  prefixIcon: Icon(Icons.description_outlined),
                ),
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                value: _payment,
                decoration: const InputDecoration(
                  labelText: 'Metode pembayaran',
                  prefixIcon: Icon(Icons.payments_outlined),
                ),
                items: const [
                  DropdownMenuItem(value: 'Transfer Bank', child: Text('Transfer Bank')),
                  DropdownMenuItem(value: 'E-Wallet', child: Text('E-Wallet (Dana, OVO, GoPay)')),
                ],
                onChanged: (value) => setState(() => _payment = value ?? 'Transfer Bank'),
              ),
              const SizedBox(height: 22),
              PrimaryButton(
                label: 'Kirim Pesanan',
                icon: Icons.send_rounded,
                loading: _loading,
                onPressed: _submit,
              ),
            ],
          );
        },
      ),
    );
  }
}
