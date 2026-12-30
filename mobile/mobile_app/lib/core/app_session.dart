import 'package:flutter/foundation.dart';
import '../models/app_user.dart';
import '../services/pixora_repository.dart';
import 'token_storage.dart';

class AppSession extends ChangeNotifier {
  AppSession(this.repository, this.storage);

  final PixoraRepository repository;
  final TokenStorage storage;

  AppUser? user;
  bool initialized = false;

  Future<void> bootstrap() async {
    final token = await storage.read();
    if (token != null && token.isNotEmpty) {
      try {
        user = await repository.me();
      } catch (_) {
        await storage.clear();
        user = null;
      }
    }
    initialized = true;
    notifyListeners();
  }

  Future<void> login(String email, String password) async {
    final result = await repository.login(email, password);
    user = result.user;
    notifyListeners();
  }

  Future<void> register({
    required String fullname,
    required String phone,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    final result = await repository.register(
      fullname: fullname,
      phone: phone,
      email: email,
      password: password,
      passwordConfirmation: passwordConfirmation,
    );
    user = result.user;
    notifyListeners();
  }

  Future<void> logout() async {
    await repository.logout();
    user = null;
    notifyListeners();
  }

  void replaceUser(AppUser updated) {
    user = updated;
    notifyListeners();
  }
}
