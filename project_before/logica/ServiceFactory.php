<?php
declare(strict_types=1);

final class ServiceFactory
{
    public static function auth(): AuthService
    {
        return new AuthService(self::users());
    }

    public static function users(): UserRepository
    {
        return self::usesSessionMocks()
            ? new SessionUserRepository()
            : new UserDao(self::client());
    }

    public static function profile(): ProfileService
    {
        return new ProfileService(self::users());
    }

    public static function library(): LibraryService
    {
        $library = self::usesSessionMocks()
            ? new SessionLibraryRepository()
            : new LibraryDao(self::client());
        return new LibraryService($library);
    }

    private static function usesSessionMocks(): bool
    {
        $provider = (string) (app_configuration()['data_provider'] ?? 'session');
        if (!in_array($provider, ['session', 'supabase'], true)) {
            throw new LogicException('El proveedor de datos configurado no es válido.');
        }
        return $provider === 'session';
    }

    private static function client(): SupabaseRestClient
    {
        $configuration = app_configuration();
        return new SupabaseRestClient(
            (string) $configuration['supabase_url'],
            (string) $configuration['supabase_api_key']
        );
    }
}
