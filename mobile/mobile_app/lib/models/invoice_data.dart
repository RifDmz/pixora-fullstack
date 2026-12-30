import 'studio_order.dart';

class InvoiceData {
  const InvoiceData({
    required this.order,
    required this.bankName,
    required this.accountNumber,
    required this.accountHolder,
    required this.confirmationWhatsappUrl,
  });

  final StudioOrder order;
  final String bankName;
  final String accountNumber;
  final String accountHolder;
  final String confirmationWhatsappUrl;

  factory InvoiceData.fromJson(Map<String, dynamic> json) {
    final bank = json['bank'] as Map<String, dynamic>? ?? const {};
    return InvoiceData(
      order: StudioOrder.fromJson(json['order'] as Map<String, dynamic>),
      bankName: bank['name']?.toString() ?? '',
      accountNumber: bank['account_number']?.toString() ?? '',
      accountHolder: bank['account_holder']?.toString() ?? '',
      confirmationWhatsappUrl:
          json['confirmation_whatsapp_url']?.toString() ?? '',
    );
  }
}
