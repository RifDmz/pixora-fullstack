class StudioPackage {
  const StudioPackage({
    required this.id,
    required this.name,
    required this.description,
    required this.price,
    required this.duration,
  });

  final int id;
  final String name;
  final String description;
  final int price;
  final String duration;

  factory StudioPackage.fromJson(Map<String, dynamic> json) {
    return StudioPackage(
      id: (json['id'] as num).toInt(),
      name: json['name']?.toString() ?? '',
      description: json['description']?.toString() ?? '',
      price: (json['price'] as num?)?.toInt() ?? 0,
      duration: json['duration']?.toString() ?? '-',
    );
  }
}
