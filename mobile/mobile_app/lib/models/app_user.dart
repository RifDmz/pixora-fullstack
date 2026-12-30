class AppUser {
  const AppUser({
    required this.id,
    required this.fullname,
    required this.email,
    required this.phone,
    required this.role,
  });

  final int id;
  final String fullname;
  final String email;
  final String phone;
  final String role;

  factory AppUser.fromJson(Map<String, dynamic> json) {
    return AppUser(
      id: (json['id'] as num).toInt(),
      fullname: json['fullname']?.toString() ?? '',
      email: json['email']?.toString() ?? '',
      phone: json['phone']?.toString() ?? '',
      role: json['role']?.toString() ?? 'user',
    );
  }

  AppUser copyWith({String? fullname, String? phone}) {
    return AppUser(
      id: id,
      fullname: fullname ?? this.fullname,
      email: email,
      phone: phone ?? this.phone,
      role: role,
    );
  }
}
