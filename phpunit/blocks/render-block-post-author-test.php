<?php
/**
 * Post Author block rendering tests.
 *
 * @package WordPress
 * @subpackage Blocks
 */

/**
 * Tests for the Post Author block.
 *
 * @group blocks
 *
 * @covers ::gutenberg_render_block_core_post_author
 */
class Render_Block_Post_Author_Test extends WP_UnitTestCase {

	/**
	 * Post by an author with no bio.
	 *
	 * @var int
	 */
	private static $post_id;

	public static function wpSetUpBeforeClass( $factory ) {
		$author_id     = $factory->user->create( array( 'display_name' => 'Post Author' ) );
		self::$post_id = $factory->post->create( array( 'post_author' => $author_id ) );
	}

	public function tear_down() {
		update_option( 'show_avatars', 1 );
		parent::tear_down();
	}

	/**
	 * Renders a Post Author block for the test post.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Rendered block.
	 */
	private function render_post_author( $attributes = array() ) {
		$parsed_block = parse_blocks( '<!-- wp:post-author ' . wp_json_encode( (object) $attributes ) . ' /-->' )[0];
		$block        = new WP_Block( $parsed_block, array( 'postId' => self::$post_id ) );

		return $block->render();
	}

	public function test_does_not_render_empty_avatar_wrapper_when_avatars_are_off() {
		update_option( 'show_avatars', 0 );

		$output = $this->render_post_author();

		$this->assertStringNotContainsString( 'wp-block-post-author__avatar', $output );
		$this->assertStringContainsString( 'Post Author', $output );
	}

	public function test_does_not_render_empty_bio_paragraph() {
		$output = $this->render_post_author( array( 'showBio' => true ) );

		$this->assertStringNotContainsString( 'wp-block-post-author__bio', $output );
	}
}
