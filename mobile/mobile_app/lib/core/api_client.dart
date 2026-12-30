import 'dart:convert';
import 'package:http/http.dart' as http;
import 'token_storage.dart';

class ApiException implements Exception {
  const ApiException(this.message, {this.statusCode, this.errors});

  final String message;
  final int? statusCode;
  final Map<String, dynamic>? errors;

  @override
  String toString() => message;
}

class ApiClient {
  ApiClient(this._tokenStorage);

  static const baseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'https://pixorastudio.my.id/api',
  );

  final TokenStorage _tokenStorage;

  Future<dynamic> get(String path, {bool authenticated = false}) {
    return _send('GET', path, authenticated: authenticated);
  }

  Future<dynamic> post(
    String path, {
    Map<String, dynamic>? body,
    bool authenticated = false,
  }) {
    return _send('POST', path, body: body, authenticated: authenticated);
  }

  Future<dynamic> put(
    String path, {
    Map<String, dynamic>? body,
    bool authenticated = false,
  }) {
    return _send('PUT', path, body: body, authenticated: authenticated);
  }

  Future<dynamic> _send(
    String method,
    String path, {
    Map<String, dynamic>? body,
    required bool authenticated,
  }) async {
    final uri = Uri.parse('${baseUrl.replaceAll(RegExp(r'/+$'), '')}/$path');
    final headers = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };

    if (authenticated) {
      final token = await _tokenStorage.read();
      if (token == null || token.isEmpty) {
        throw const ApiException('Sesi login tidak tersedia.', statusCode: 401);
      }
      headers['Authorization'] = 'Bearer $token';
    }

    late http.Response response;
    try {
      if (method == 'POST') {
        response = await http
            .post(uri, headers: headers, body: jsonEncode(body ?? {}))
            .timeout(const Duration(seconds: 20));
      } else if (method == 'PUT') {
        response = await http
            .put(uri, headers: headers, body: jsonEncode(body ?? {}))
            .timeout(const Duration(seconds: 20));
      } else {
        response = await http
            .get(uri, headers: headers)
            .timeout(const Duration(seconds: 20));
      }
    } on Exception {
      throw const ApiException(
        'Tidak dapat terhubung ke server. Periksa alamat API dan koneksi jaringan.',
      );
    }

    Map<String, dynamic> payload;
    try {
      payload = jsonDecode(response.body) as Map<String, dynamic>;
    } on Exception {
      throw ApiException(
        'Respons server bukan JSON yang valid.',
        statusCode: response.statusCode,
      );
    }

    if (response.statusCode < 200 || response.statusCode >= 300) {
      throw ApiException(
        payload['message']?.toString() ?? 'Permintaan gagal.',
        statusCode: response.statusCode,
        errors: payload['errors'] as Map<String, dynamic>?,
      );
    }

    return payload['data'];
  }
}
