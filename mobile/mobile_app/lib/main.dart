import 'package:flutter/material.dart';
import 'core/api_client.dart';
import 'core/app_session.dart';
import 'core/app_theme.dart';
import 'core/token_storage.dart';
import 'screens/login_screen.dart';
import 'screens/main_shell.dart';
import 'screens/splash_screen.dart';
import 'services/pixora_repository.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final storage = TokenStorage();
  final client = ApiClient(storage);
  final repository = PixoraRepository(client, storage);
  final session = AppSession(repository, storage);
  runApp(PixoraApp(session: session));
  await session.bootstrap();
}

class PixoraApp extends StatelessWidget {
  const PixoraApp({super.key, required this.session});

  final AppSession session;

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: session,
      builder: (context, _) {
        return MaterialApp(
          title: 'Pixora Studio',
          debugShowCheckedModeBanner: false,
          theme: buildAppTheme(),
          home: !session.initialized
              ? const SplashScreen()
              : session.user == null
                  ? LoginScreen(session: session)
                  : MainShell(session: session),
        );
      },
    );
  }
}
