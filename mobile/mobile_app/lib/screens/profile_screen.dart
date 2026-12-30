import 'package:flutter/material.dart';
import '../core/api_client.dart';
import '../core/app_session.dart';
import '../core/app_theme.dart';
import '../widgets/app_logo.dart';
import '../widgets/primary_button.dart';
import 'orders_screen.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key, required this.session});
  final AppSession session;

  @override
  Widget build(BuildContext context) {
    final user = session.user!;
    return SafeArea(
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 18, 20, 32),
        children: [
          const AppLogo(compact: true),
          const SizedBox(height: 26),
          Center(
            child: CircleAvatar(
              radius: 46,
              backgroundColor: AppColors.primarySoft,
              child: Text(
                user.fullname.isEmpty ? '?' : user.fullname[0].toUpperCase(),
                style: const TextStyle(color: AppColors.primary, fontSize: 34, fontWeight: FontWeight.w900),
              ),
            ),
          ),
          const SizedBox(height: 14),
          Text(user.fullname, textAlign: TextAlign.center, style: Theme.of(context).textTheme.titleLarge),
          Text(user.email, textAlign: TextAlign.center),
          const SizedBox(height: 24),
          Card(
            child: Column(
              children: [
                ListTile(
                  leading: const Icon(Icons.phone_outlined, color: AppColors.primary),
                  title: const Text('Nomor WhatsApp'),
                  subtitle: Text(user.phone.isEmpty ? 'Belum diisi' : user.phone),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.receipt_long_outlined, color: AppColors.primary),
                  title: const Text('Riwayat Pesanan'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(context).push(
                    MaterialPageRoute(
                      builder: (_) => OrdersScreen(repository: session.repository),
                    ),
                  ),
                ),
                const Divider(height: 1),
                ListTile(
                  leading: const Icon(Icons.edit_outlined, color: AppColors.primary),
                  title: const Text('Edit Profil'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => _editProfile(context),
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),
          OutlinedButton.icon(
            onPressed: () async => session.logout(),
            icon: const Icon(Icons.logout_rounded),
            label: const Text('Keluar'),
          ),
        ],
      ),
    );
  }

  Future<void> _editProfile(BuildContext context) async {
    final name = TextEditingController(text: session.user!.fullname);
    final phone = TextEditingController(text: session.user!.phone);
    bool loading = false;

    await showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: AppColors.surface,
      builder: (sheetContext) => StatefulBuilder(
        builder: (context, setModalState) {
          return Padding(
            padding: EdgeInsets.fromLTRB(20, 24, 20, MediaQuery.viewInsetsOf(context).bottom + 24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Text('Edit Profil', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 18),
                TextField(controller: name, decoration: const InputDecoration(labelText: 'Nama lengkap')),
                const SizedBox(height: 14),
                TextField(controller: phone, keyboardType: TextInputType.phone, decoration: const InputDecoration(labelText: 'Nomor WhatsApp')),
                const SizedBox(height: 20),
                PrimaryButton(
                  label: 'Simpan',
                  loading: loading,
                  onPressed: () async {
                    setModalState(() => loading = true);
                    try {
                      final updated = await session.repository.updateProfile(
                        fullname: name.text.trim(),
                        phone: phone.text.trim(),
                      );
                      session.replaceUser(updated);
                      if (sheetContext.mounted) Navigator.pop(sheetContext);
                    } on ApiException catch (error) {
                      if (sheetContext.mounted) {
                        ScaffoldMessenger.of(sheetContext).showSnackBar(SnackBar(content: Text(error.message)));
                      }
                    } finally {
                      if (sheetContext.mounted) setModalState(() => loading = false);
                    }
                  },
                ),
              ],
            ),
          );
        },
      ),
    );
    name.dispose();
    phone.dispose();
  }
}
