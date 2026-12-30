import 'package:flutter/material.dart';
import '../core/app_theme.dart';

class AppLogo extends StatelessWidget {
  const AppLogo({super.key, this.compact = false});

  final bool compact;

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(
          width: compact ? 42 : 62,
          height: compact ? 42 : 62,
          decoration: BoxDecoration(
            color: AppColors.primary,
            borderRadius: BorderRadius.circular(compact ? 12 : 18),
            boxShadow: const [
              BoxShadow(
                color: Color(0x55FF6B0B),
                blurRadius: 20,
              ),
            ],
          ),
          child: Icon(
            Icons.photo_camera_rounded,
            color: Colors.white,
            size: compact ? 24 : 34,
          ),
        ),
        if (compact) ...[
          const SizedBox(width: 10),
          const Text(
            'PIXORA STUDIO',
            style: TextStyle(
              color: AppColors.primary,
              fontSize: 19,
              fontWeight: FontWeight.w900,
              letterSpacing: 0.8,
            ),
          ),
        ],
      ],
    );
  }
}
