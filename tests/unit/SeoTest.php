<?php
/**
 * Dependency-free tests for the pure JSON-LD builders in CC_Seo.
 * Run: php tests/unit/SeoTest.php
 */

define( 'ABSPATH', __DIR__ . '/' );
require __DIR__ . '/../../wp-content/plugins/coaching-platform/includes/class-seo.php';

$GLOBALS['t_pass'] = 0;
$GLOBALS['t_fail'] = array();
function check( string $name, $expected, $actual ): void {
	if ( $expected === $actual ) {
		$GLOBALS['t_pass']++;
		echo "  ok   $name\n";
		return;
	}
	$GLOBALS['t_fail'][] = $name;
	echo "  FAIL $name\n       expected " . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . "\n";
}

$c = static fn( int $n ): array => array_map( static fn( $i ) => array( 'url' => "https://s.test/courses/c$i/", 'title' => "Course $i" ), range( 1, $n ) );

echo "ItemList\n";
check( 'none for 0 courses', null, CC_Seo::item_list( array() ) );
check( 'none for 2 courses', null, CC_Seo::item_list( $c( 2 ) ) );
$list = CC_Seo::item_list( $c( 3 ) );
check( 'present for 3 courses', 'ItemList', $list['@type'] ?? '' );
check( 'positions start at 1 and follow order', array( 1, 2, 3 ), array_column( $list['itemListElement'], 'position' ) );
check( 'positions stay sequential for a non-list input', array( 1, 2, 3 ), array_column( CC_Seo::item_list( array( 5 => $c( 3 )[0], 9 => $c( 3 )[1], 11 => $c( 3 )[2] ) )['itemListElement'], 'position' ) );

echo "CourseInstance\n";
$offer = array( '@type' => 'Offer', 'price' => '6000.00', 'priceCurrency' => 'BDT' );
$i     = CC_Seo::course_instance( array( 'name' => 'Evening A', 'delivery_mode' => 'hybrid', 'start_date' => '2026-11-01', 'end_date' => '2027-03-01' ), $offer );
check( 'type and name', array( 'CourseInstance', 'Evening A' ), array( $i['@type'], $i['name'] ) );
check( 'hybrid maps to blended', 'blended', $i['courseMode'] );
check( 'physical maps to onsite', 'onsite', CC_Seo::course_instance( array( 'delivery_mode' => 'physical' ), $offer )['courseMode'] );
check( 'online maps to online', 'online', CC_Seo::course_instance( array( 'delivery_mode' => 'online' ), $offer )['courseMode'] );
check( 'dates carried', array( '2026-11-01', '2027-03-01' ), array( $i['startDate'], $i['endDate'] ) );
check( 'open-ended batch has no endDate', false, isset( CC_Seo::course_instance( array( 'delivery_mode' => 'online', 'start_date' => '2026-11-01', 'end_date' => null ), $offer )['endDate'] ) );
check( 'offer is nested with its price', '6000.00', $i['offers']['price'] );


echo "Plain text and Offer\n";
check( 'entities decoded', 'Hair Care & Dressing – L2', CC_Seo::text( 'Hair Care &#038; Dressing &#8211; L2' ) );
check( 'tags stripped, whitespace collapsed', 'a b', CC_Seo::text( "<p>a</p>\n  <script>x()</script><b>b</b>" ) );
check( 'description takes first non-empty candidate', 'from excerpt', CC_Seo::description( array( '', '<p>from excerpt</p>', 'body' ) ) );
check( 'description trimmed to max with ellipsis', true, mb_strlen( CC_Seo::description( array( str_repeat( 'শব্দ ', 80 ) ) ) ) <= 160 );
check( 'paid offer', 'Paid', CC_Seo::offer_category( '21000.00' ) );
check( 'free offer', 'Free', CC_Seo::offer_category( 0 ) );
check( 'workload from hours', 'PT360H', CC_Seo::workload( '360' ) );
check( 'no workload when unknown', null, CC_Seo::workload( '' ) );
$w = CC_Seo::course_instance( array( 'name' => 'A &#038; B', 'delivery_mode' => 'physical' ), $offer, 270, 'bn' );
check( 'instance carries workload and language', array( 'PT270H', 'bn' ), array( $w['courseWorkload'], $w['inLanguage'] ) );
check( 'instance name decoded', 'A & B', $w['name'] );
check( 'instance omits workload when not given', false, isset( $i['courseWorkload'] ) );

echo "BreadcrumbList\n";
check( 'none for a single crumb', null, CC_Seo::breadcrumbs( array( array( 'name' => 'Home', 'url' => 'https://s.test/' ) ) ) );
$b = CC_Seo::breadcrumbs( array( array( 'name' => 'Home', 'url' => 'https://s.test/' ), array( 'name' => 'Courses', 'url' => 'https://s.test/courses/' ), array( 'name' => 'X &#038; Y', 'url' => 'https://s.test/courses/x/' ) ) );
check( 'positions and decoded name', array( array( 1, 2, 3 ), 'X & Y' ), array( array_column( $b['itemListElement'], 'position' ), $b['itemListElement'][2]['name'] ) );

echo "\n" . $GLOBALS['t_pass'] . ' passed, ' . count( $GLOBALS['t_fail'] ) . " failed\n";
exit( $GLOBALS['t_fail'] ? 1 : 0 );
