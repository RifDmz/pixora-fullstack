import '../core/api_client.dart';
import '../core/token_storage.dart';
import '../models/app_user.dart';
import '../models/invoice_data.dart';
import '../models/studio_order.dart';
import '../models/studio_package.dart';

class AuthResult {
  const AuthResult({required this.token, required this.user});

  final String token;
  final AppUser user;
}

class PixoraRepository {
  PixoraRepository(this._client, this._storage);

  final ApiClient _client;
  final TokenStorage _storage;

  Future<AuthResult> login(String email, String password) async {
    final data = await _client.post(
      'auth/login',
      body: {'email': email, 'password': password},
    ) as Map<String, dynamic>;
    final result = AuthResult(
      token: data['token'].toString(),
      user: AppUser.fromJson(data['user'] as Map<String, dynamic>),
    );
    await _storage.write(result.token);
    return result;
  }

  Future<AuthResult> register({
    required String fullname,
    required String phone,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final data = await _client.post(
      'auth/register',
      body: {
        'fullname': fullname,
        'phone': phone,
        'email': email,
        'password': password,
        'password_confirmation': passwordConfirmation,
      },
    ) as Map<String, dynamic>;
    final result = AuthResult(
      token: data['token'].toString(),
      user: AppUser.fromJson(data['user'] as Map<String, dynamic>),
    );
    await _storage.write(result.token);
    return result;
  }

  Future<AppUser> me() async {
    final data = await _client.get('auth/me', authenticated: true)
        as Map<String, dynamic>;
    return AppUser.fromJson(data);
  }

  Future<void> logout() async {
    try {
      await _client.post('auth/logout', authenticated: true);
    } finally {
      await _storage.clear();
    }
  }

  Future<List<StudioPackage>> packages() async {
    final data = await _client.get('packages') as List<dynamic>;
    return data
        .map((item) => StudioPackage.fromJson(item as Map<String, dynamic>))
        .toList();
  }

  Future<List<StudioOrder>> orders() async {
    final data = await _client.get('orders', authenticated: true)
        as List<dynamic>;
    return data
        .map((item) => StudioOrder.fromJson(item as Map<String, dynamic>))
        .toList();
  }

  Future<StudioOrder> order(int id) async {
    final data = await _client.get('orders/$id', authenticated: true)
        as Map<String, dynamic>;
    return StudioOrder.fromJson(data);
  }

  Future<StudioOrder> createOrder({
    required int packageId,
    required String description,
    required String paymentMethod,
  }) async {
    final data = await _client.post(
      'orders',
      authenticated: true,
      body: {
        'package_id': packageId,
        'description': description,
        'payment_method': paymentMethod,
      },
    ) as Map<String, dynamic>;
    return StudioOrder.fromJson(data);
  }

  Future<InvoiceData> invoice(int orderId) async {
    final data = await _client.get(
      'orders/$orderId/invoice',
      authenticated: true,
    ) as Map<String, dynamic>;
    return InvoiceData.fromJson(data);
  }

  Future<AppUser> updateProfile({
    required String fullname,
    required String phone,
  }) async {
    final data = await _client.put(
      'profile',
      authenticated: true,
      body: {'fullname': fullname, 'phone': phone},
    ) as Map<String, dynamic>;
    return AppUser.fromJson(data);
  }
}
