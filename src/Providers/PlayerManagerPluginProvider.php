<?php

namespace MaitreAntho\PlayerManager\Providers;

use App\Models\Role;
use App\Models\Subuser;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;
use MaitreAntho\PlayerManager\Console\Commands\CollectCommand;
use MaitreAntho\PlayerManager\Console\Commands\PruneCommand;

class PlayerManagerPluginProvider extends ServiceProvider
{
    /** Bumped with every release; drives the one-shot view cache clear after an update. */
    private const VERSION = '1.1.1';

    public function register(): void {}

    public function boot(): void
    {
        $this->clearCompiledViewsAfterUpdate();

        // Server subusers: see players, act on them (kick, ban, message...), run raw
        // commands, change the server's game settings. Owners and admins have all four.
        Subuser::registerCustomPermissions('players', ['read', 'manage', 'command', 'configure'], 'player-manager::strings.permissions', 'tabler-users');

        // Admin roles: the overview page of eggs and games.
        Role::registerCustomPermissions(['playerManager' => ['view', 'update']]);
        Role::registerCustomModelIcon('playerManager', 'tabler-users');

        Schedule::command(CollectCommand::class)->everyMinute()->withoutOverlapping(5);
        Schedule::command(PruneCommand::class)->daily();
    }

    /**
     * After the plugin is updated, a panel that precompiled its views (php artisan
     * view:cache) keeps serving the previous compiled Blade, which can hide the new
     * sections until someone runs view:clear by hand. Do it once per version so an
     * update shows up on its own. Guarded by a cache marker, it runs a single time
     * after each upgrade and is a no-op on every following request.
     */
    private function clearCompiledViewsAfterUpdate(): void
    {
        try {
            if (Cache::get('player-manager.views-version') === self::VERSION) {
                return;
            }

            Artisan::call('view:clear');
            Cache::forever('player-manager.views-version', self::VERSION);
        } catch (\Throwable $e) {
            // A cache or filesystem hiccup must never take the panel down.
        }
    }
}
