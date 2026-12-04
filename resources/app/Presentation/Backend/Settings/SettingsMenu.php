<?php declare(strict_types=1);

namespace App\Presentation\Backend\Settings;

use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuProvider;


/** The item of the settings in the administration menu of drago-ex/drago-ui. */
final class SettingsMenu implements MenuProvider
{
	public function getItems(): array
	{
		return [new MenuItem('settings', 'Settings', 'Backend:Settings:default', 'bi-gear', section: 'system', order: 20)];
	}
}
