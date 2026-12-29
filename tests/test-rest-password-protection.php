<?php

class Filterable_Portfolio_REST_Password_Protection_Test extends WP_UnitTestCase {
	public function test_anonymous_collection_does_not_return_password_protected_portfolios() {
		$protected_id = wp_insert_post(
			array(
				'post_type'     => 'portfolio',
				'post_status'   => 'publish',
				'post_password' => 'secret',
				'post_title'    => 'Protected portfolio',
				'post_content'  => 'Protected content',
				'post_excerpt'  => 'Protected excerpt',
				'post_date'     => '2024-01-01 00:00:00',
			),
			true
		);
		$public_id    = wp_insert_post(
			array(
				'post_type'    => 'portfolio',
				'post_status'  => 'publish',
				'post_title'   => 'Public portfolio',
				'post_content' => 'Public content',
				'post_excerpt' => 'Public excerpt',
				'post_date'    => '2024-01-02 00:00:00',
			),
			true
		);

		$this->assertNotWPError( $protected_id );
		$this->assertNotWPError( $public_id );

		wp_set_current_user( 0 );

		$request = new WP_REST_Request( 'GET', '/filterable-portfolio/v1/portfolios' );
		$request->set_param( 'fields', array( 'content', 'excerpt' ) );
		$request->set_param( 'page', 1 );
		$request->set_param( 'per_page', 1 );
		$request->set_param( 'order', 'asc' );
		$request->set_param( 'orderby', 'date' );

		$response = rest_do_request( $request );
		$data     = $response->get_data();

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array( $public_id ), wp_list_pluck( $data['data']['items'], 'id' ) );
		$this->assertStringContainsString( 'Public content', $data['data']['items'][0]['content'] );
		$this->assertStringContainsString( 'Public excerpt', $data['data']['items'][0]['excerpt'] );
		$this->assertStringNotContainsString( 'Protected content', wp_json_encode( $data ) );
		$this->assertStringNotContainsString( 'Protected excerpt', wp_json_encode( $data ) );
	}
}