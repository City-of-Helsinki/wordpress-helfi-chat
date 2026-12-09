<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Chat\Integrations\CookieConsent\Cookies;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CityOfHelsinki\WordPress\CookieConsent\Features\Interfaces\Known_Cookie_Data;

final class Humany_Prefix_Suffix_Session_Storage implements Known_Cookie_Data
{
	public function issuer(): string
	{
		return 'wds.ace.teliacompany.com';
	}

	public function name(): string
	{
		return '*_humany_*';
	}

	public function label(): string
	{
		return '*_humany_*';
	}

	public function descriptionTranslations(): array
	{
		return array(
			'fi' => 'Humany-chatin käyttämä paikallinen tallennus.',
			'sv' => 'Lokal lagring som används av Humany-chat.',
			'en' => 'Local storage used by the Humany chat.',
		);
	}

	public function retentionTranslations(): array
	{
		return array(
			'fi' => '-',
			'sv' => '-',
			'en' => '-'
		);
	}

	public function type(): string
	{
		return 'sessionstorage';
	}

	public function category(): string
	{
		return 'functional';
	}
}
