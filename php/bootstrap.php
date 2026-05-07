<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/core/JsonResponse.php';
require_once __DIR__ . '/core/SessionManager.php';
require_once __DIR__ . '/core/RateLimiter.php';
require_once __DIR__ . '/core/EventBus.php';
require_once __DIR__ . '/core/SchemaProvisioner.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/PropertyRepository.php';
require_once __DIR__ . '/repositories/BookingRepository.php';
require_once __DIR__ . '/repositories/NotificationRepository.php';
require_once __DIR__ . '/repositories/AuditLogRepository.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/PropertyService.php';
require_once __DIR__ . '/services/PaymentGatewayStrategy.php';
require_once __DIR__ . '/services/TelebirrPaymentStrategy.php';
require_once __DIR__ . '/services/ChapaPaymentStrategy.php';
require_once __DIR__ . '/services/NotificationService.php';
require_once __DIR__ . '/services/BookingService.php';
require_once __DIR__ . '/services/FileUploadService.php';

SchemaProvisioner::ensure($conn);
