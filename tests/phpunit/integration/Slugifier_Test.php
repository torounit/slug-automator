<?php
/**
 * Tests for the Slugifier class against real AI models.
 *
 * These tests are skipped unless an AI provider API key (e.g. ANTHROPIC_API_KEY)
 * is configured. See AGENTS.md for how to set it up locally.
 *
 * @package Slug_Automator\Tests
 */

declare(strict_types=1);

namespace Slug_Automator\Tests\Integration;

use Slug_Automator\Slugifier;

/**
 * Class Slugifier_Test
 *
 * @group ai
 */
class Slugifier_Test extends \WP_UnitTestCase {

	private const SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

	/**
	 * Slugifier instance.
	 *
	 * @var Slugifier
	 */
	private Slugifier $slugifier;

	/**
	 * Sets up the test.
	 */
	public function set_up(): void {
		parent::set_up();

		if ( ! wp_ai_client_prompt( 'ping' )->is_supported_for_text_generation() ) {
			$this->markTestSkipped( 'No AI provider is configured. Set an API key such as ANTHROPIC_API_KEY to run the AI tests.' );
		}

		$this->slugifier = new Slugifier();
	}

	/**
	 * Titles and the romanizations their slugs must not contain.
	 *
	 * @return array<string, array{0: string, 1: list<string>}>
	 */
	public function data_titles(): array {
		return array(
			'japanese greeting' => array( 'こんにちは', array( 'konnichiha', 'konnichiwa' ) ),
			'japanese sentence' => array( '東京の天気', array( 'tenki' ) ),
			'mixed scripts'     => array( 'WordPressでブログを始める', array( 'hajimeru' ) ),
			'english title'     => array( 'Hello World', array() ),
		);
	}

	/**
	 * The title is translated semantically, not transliterated.
	 *
	 * @dataProvider data_titles
	 *
	 * @param string   $title     Post title.
	 * @param string[] $forbidden Words the slug must not contain.
	 */
	public function test_generate_translates_title( string $title, array $forbidden ): void {
		$slug = $this->slugifier->generate( $title );

		$this->assertIsString( $slug );
		$this->assertMatchesRegularExpression( self::SLUG_PATTERN, $slug );

		foreach ( $forbidden as $word ) {
			$this->assertStringNotContainsString( $word, $slug );
		}
	}

	/**
	 * A slug different from the one to avoid is generated.
	 */
	public function test_generate_avoids_given_slug(): void {
		$avoid = $this->slugifier->generate( '東京の天気' );
		$this->assertIsString( $avoid );

		$slug = $this->slugifier->generate( '東京の天気', $avoid );

		$this->assertIsString( $slug );
		$this->assertMatchesRegularExpression( self::SLUG_PATTERN, $slug );
		$this->assertNotSame( $avoid, $slug );
	}
}
