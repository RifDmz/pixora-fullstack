class StudioOrder {
  const StudioOrder({
    required this.id,
    required this.userId,
    required this.packageName,
    required this.description,
    required this.contactEmail,
    required this.whatsapp,
    required this.paymentMethod,
    required this.status,
    required this.paymentStatus,
    required this.progressStatus,
    required this.price,
    required this.orderedAt,
    this.packageId,
    this.packageDuration,
    this.resultLink,
  });

  final int id;
  final int userId;
  final int? packageId;
  final String packageName;
  final String? packageDuration;
  final String description;
  final String contactEmail;
  final String whatsapp;
  final String paymentMethod;
  final String status;
  final String paymentStatus;
  final String progressStatus;
  final int price;
  final String? resultLink;
  final String orderedAt;

  factory StudioOrder.fromJson(Map<String, dynamic> json) {
    return StudioOrder(
      id: (json['id'] as num).toInt(),
      userId: (json['user_id'] as num).toInt(),
      packageId: (json['package_id'] as num?)?.toInt(),
      packageName: json['package_name']?.toString() ?? '',
      packageDuration: json['package_duration']?.toString(),
      description: json['description']?.toString() ?? '',
      contactEmail: json['contact_email']?.toString() ?? '',
      whatsapp: json['whatsapp']?.toString() ?? '',
      paymentMethod: json['payment_method']?.toString() ?? '',
      status: json['status']?.toString() ?? 'pending',
      paymentStatus: json['payment_status']?.toString() ?? 'Pending',
      progressStatus: json['progress_status']?.toString() ?? 'Menunggu Produk',
      price: (json['price'] as num?)?.toInt() ?? 0,
      resultLink: json['result_link']?.toString(),
      orderedAt: json['ordered_at']?.toString() ?? '',
    );
  }
}
