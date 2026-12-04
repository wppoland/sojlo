<?php
/**
 * Admin settings page for Minimum, under the WooCommerce menu.
 *
 * @package Minimum\Rules
 */

declare(strict_types=1);

namespace Minimum\Rules;

defined( 'ABSPATH' ) || exit;

use Minimum\Contract\HasHooks;

/**
 * Renders the WooCommerce submenu settings screen: a rules builder (scope, min,
 * max, step), a minimum order total and customisable notice messages.
 */
final class Admin implements HasHooks {

	private const PAGE    = 'minimum-settings';
	private const GROUP   = 'minimum_settings_group';
	private const SECTION = 'minimum_general';

	/**
	 * Lazily-built PRO upsell renderer.
	 *
	 * @var ProUpsell|null
	 */
	private ?ProUpsell $pro_upsell = null;

	/**
	 * Constructor.
	 *
	 * @param Settings $settings Settings store.
	 */
	public function __construct(
		private readonly Settings $settings,
	) {}

	/**
	 * Shared PRO upsell renderer.
	 */
	private function pro_upsell(): ProUpsell {
		return $this->pro_upsell ??= new ProUpsell();
	}

	/**
	 * Register admin hooks.
	 */
	public function registerHooks(): void {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_init', array( $this, 'add_privacy_policy_content' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter(
			'plugin_action_links_' . plugin_basename( \Minimum\PLUGIN_FILE ),
			array( $this, 'action_links' ),
		);
		$this->pro_upsell()->registerHooks();
	}

	/**
	 * Add a Settings link on the plugins screen.
	 *
	 * @param mixed $links Existing action links.
	 * @return array<int, string>
	 */
	public function action_links( mixed $links ): array {
		$links = is_array( $links ) ? $links : array();

		$url           = admin_url( 'admin.php?page=' . self::PAGE );
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( $url ),
			esc_html__( 'Settings', 'sojlo' ),
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	/**
	 * Register the WooCommerce submenu page.
	 */
	public function add_menu_page(): void {
		add_submenu_page(
			'woocommerce',
			__( 'Sojlo: minimum order rules', 'sojlo' ),
			__( 'Sojlo', 'sojlo' ),
			'manage_woocommerce',
			self::PAGE,
			array( $this, 'render_page' ),
		);
	}

	/**
	 * Register the setting and its sanitiser.
	 */
	public function register_settings(): void {
		register_setting(
			self::GROUP,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this->settings, 'sanitize' ),
				'default'           => Settings::defaults(),
			),
		);
        // The submenu is gated on manage_woocommerce, but options.php checks
        // manage_options unless told otherwise. Without this a shop manager can
        // open the screen, fill it in, press Save and be told they are not
        // allowed to manage options for this site.
        add_filter(
            'option_page_capability_' . self::GROUP,
            static fn (): string => 'manage_woocommerce',
        );


		add_settings_section(
			self::SECTION,
			'',
			'__return_false',
			self::PAGE,
		);
	}

	/**
	 * Enqueue the admin assets on this settings page only.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public function enqueue_assets( string $hook ): void {
		if ( false === strpos( $hook, self::PAGE ) ) {
			return;
		}

		$plugin = \Minimum\Plugin::instance();

		wp_enqueue_style(
			'minimum-admin',
			$plugin->url( 'assets/css/admin.css' ),
			array(),
			\Minimum\VERSION,
		);

		wp_enqueue_script(
			'minimum-admin',
			$plugin->url( 'assets/js/admin.js' ),
			array(),
			\Minimum\VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			),
		);

		wp_localize_script(
			'minimum-admin',
			'minimumAdmin',
			array(
				'optionName' => Settings::OPTION,
				'scopes'     => $this->scope_choices(),
				'i18n'       => array(
					'remove'      => __( 'Remove', 'sojlo' ),
					'targetLabel' => __( 'Target ID', 'sojlo' ),
					'scopeLabel'  => __( 'Scope', 'sojlo' ),
					'minLabel'    => __( 'Min', 'sojlo' ),
					'maxLabel'    => __( 'Max', 'sojlo' ),
					'stepLabel'   => __( 'Step', 'sojlo' ),
				),
			),
		);
	}

	/**
	 * Available rule scopes, label keyed by stored value.
	 *
	 * @return array<string, string>
	 */
	private function scope_choices(): array {
		return array(
			'global'   => __( 'All products (global)', 'sojlo' ),
			'product'  => __( 'Specific product', 'sojlo' ),
			'category' => __( 'Product category', 'sojlo' ),
		);
	}

	/**
	 * Render the settings page.
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$all     = $this->settings->all();
		// Stored rules, not rules(): add-ons inject per-visitor rows through its
		// filter, and a row rendered here is written back on save.
		$rules   = array_values( array_filter( array_map( array( $this->settings, 'sanitize_rule' ), array_filter( (array) $all['rules'], 'is_array' ) ) ) );
		$enabled = (bool) $all['enabled'];
		$name    = Settings::OPTION;
		?>
		<div class="wrap minimum-settings">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php $this->pro_upsell()->banner(); ?>

			<p class="minimum-settings__lead">
				<?php esc_html_e( 'Define quantity rules and a minimum order total. Rules are enforced when products are added to the cart and again at checkout, with clear notices that block checkout until every rule is satisfied.', 'sojlo' ); ?>
			</p>

			<form method="post" action="options.php">
				<?php settings_fields( self::GROUP ); ?>

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Enforcement', 'sojlo' ); ?></th>
							<td>
								<label for="minimum_enabled">
									<input
										type="checkbox"
										id="minimum_enabled"
										name="<?php echo esc_attr( $name ); ?>[enabled]"
										value="1"
										<?php checked( $enabled, true ); ?>
									/>
									<?php esc_html_e( 'Enforce quantity and order-total rules.', 'sojlo' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'Master switch. Turn this off to keep your rules saved but stop enforcing them at the cart and checkout.', 'sojlo' ); ?></p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="minimum_order_total"><?php esc_html_e( 'Minimum order total', 'sojlo' ); ?></label>
							</th>
							<td>
								<input
									type="number"
									id="minimum_order_total"
									name="<?php echo esc_attr( $name ); ?>[min_order_total]"
									value="<?php echo esc_attr( (string) (float) $all['min_order_total'] ); ?>"
									min="0"
									step="0.01"
									class="small-text"
								/>
								<span class="minimum-currency"><?php echo esc_html( $this->currency_symbol() ); ?></span>
								<p class="description"><?php esc_html_e( 'The smallest cart subtotal a customer can check out with. Set to 0 to disable the order-total rule.', 'sojlo' ); ?></p>
							</td>
						</tr>
					</tbody>
				</table>

				<h2 class="minimum-section-title"><?php esc_html_e( 'Quantity rules', 'sojlo' ); ?></h2>
				<p class="description minimum-rules-intro">
					<?php esc_html_e( 'Each rule sets a floor, a ceiling and a step for how many units a customer can buy. When several rules could apply, the most specific one wins: a product rule beats a category rule, which beats the global rule. Leave any field at 0 to ignore that constraint.', 'sojlo' ); ?>
				</p>

				<div id="minimum-rules">
					<p id="minimum-rules-empty" class="minimum-empty"<?php echo array() === $rules ? '' : ' hidden'; ?>>
						<?php esc_html_e( 'No rules yet. Add your first quantity rule below.', 'sojlo' ); ?>
					</p>
					<table class="widefat minimum-rules-table"<?php echo array() === $rules ? ' hidden' : ''; ?>>
						<caption class="minimum-rules-caption">
							<?php esc_html_e( 'Floor (min), ceiling (max) and step apply per scope. To target a single product or a category, paste its numeric ID, open the product or category in the editor and read the post or term ID from the URL (the post= or tag_ID= number).', 'sojlo' ); ?>
						</caption>
						<thead>
							<tr>
								<th scope="col"><abbr title="<?php esc_attr_e( 'Which products this rule covers: every product, one product, or a whole category.', 'sojlo' ); ?>"><?php esc_html_e( 'Scope', 'sojlo' ); ?></abbr></th>
								<th scope="col"><abbr title="<?php esc_attr_e( 'The numeric ID of the product or category this rule targets. Ignored for the global scope.', 'sojlo' ); ?>"><?php esc_html_e( 'Product / Category ID', 'sojlo' ); ?></abbr></th>
								<th scope="col"><abbr title="<?php esc_attr_e( 'Floor: customers must buy at least this many. 0 sets no floor.', 'sojlo' ); ?>"><?php esc_html_e( 'Min', 'sojlo' ); ?></abbr></th>
								<th scope="col"><abbr title="<?php esc_attr_e( 'Ceiling: customers can buy at most this many. 0 sets no ceiling.', 'sojlo' ); ?>"><?php esc_html_e( 'Max', 'sojlo' ); ?></abbr></th>
								<th scope="col"><abbr title="<?php esc_attr_e( 'Quantity must be a multiple of this number, e.g. 6 forces 6, 12, 18. 0 or 1 allows any amount.', 'sojlo' ); ?>"><?php esc_html_e( 'Step', 'sojlo' ); ?></abbr></th>
								<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'sojlo' ); ?></span></th>
							</tr>
						</thead>
						<tbody id="minimum-rules-rows">
							<?php foreach ( $rules as $i => $rule ) : ?>
								<?php $this->render_rule_row( $name, (int) $i, $rule ); ?>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p>
						<button type="button" id="minimum-add-rule" class="button">
							<?php esc_html_e( '+ Add rule', 'sojlo' ); ?>
						</button>
					</p>
				</div>

				<h2 class="minimum-section-title"><?php esc_html_e( 'Notice messages', 'sojlo' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Shown to a customer when a rule is not met. Each {token} is swapped for the live value at checkout, so the message names the exact product and number.', 'sojlo' ); ?>
				</p>
				<p class="description minimum-token-example">
					<?php
					printf(
						/* translators: 1: template with tokens, 2: the same message after tokens are filled in. */
						esc_html__( 'Example: %1$s becomes %2$s', 'sojlo' ),
						'<code>' . esc_html__( 'You must buy at least {min} of "{product}".', 'sojlo' ) . '</code>',
						'<code class="minimum-token-rendered">' . esc_html__( 'You must buy at least 6 of "Espresso Beans".', 'sojlo' ) . '</code>',
					);
					?>
				</p>

				<table class="form-table" role="presentation">
					<tbody>
						<?php
						$this->render_message_field( $name, 'msg_min_qty', __( 'Below minimum quantity', 'sojlo' ), '{min}, {product}' );
						$this->render_message_field( $name, 'msg_max_qty', __( 'Above maximum quantity', 'sojlo' ), '{max}, {product}' );
						$this->render_message_field( $name, 'msg_step_qty', __( 'Invalid step quantity', 'sojlo' ), '{step}, {product}' );
						$this->render_message_field( $name, 'msg_min_total', __( 'Below minimum order total', 'sojlo' ), '{min}, {total}' );
						?>
					</tbody>
				</table>

				<?php submit_button(); ?>
			</form>

			<?php
			$this->render_companion_card();
			$this->pro_upsell()->cards();
			?>
		</div>
		<?php
	}

	/**
	 * Cross-recommendation card for sister plugins (Shiplume - Free Shipping Progress Bar).
	 * Strictly scoped to the Sojlo settings screen per WordPress.org Guideline 11.
	 */
	private function render_companion_card(): void {
		$is_nudge_active = defined( '\\Nudge\\VERSION' ) || ( function_exists( 'is_plugin_active' ) && ( is_plugin_active( 'nudge/shiplume.php' ) || is_plugin_active( 'shiplume/shiplume.php' ) ) );

		?>
		<div class="card" style="max-width: 800px; margin-top: 24px; padding: 18px 22px;">
			<h2 class="title" style="margin-top: 0; font-size: 15px;"><?php echo esc_html__( 'Complementary integration: Shiplume - Shipping Progress Bar for WooCommerce', 'sojlo' ); ?></h2>
			<p style="color: #50575e; line-height: 1.5;">
				<?php echo esc_html__( 'Pair your minimum order rules with an interactive free shipping progress bar that nudges shoppers to add more to their cart.', 'sojlo' ); ?>
			</p>
			<?php if ( $is_nudge_active ) : ?>
				<p style="color: #007017; font-weight: 600; margin-bottom: 0;">
					<span class="dashicons dashicons-yes-alt" style="vertical-align: text-bottom;"></span>
					<?php echo esc_html__( 'Shiplume is active.', 'sojlo' ); ?>
				</p>
			<?php else : ?>
				<p style="margin-bottom: 0;">
					<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=' . rawurlencode( 'Shiplume - Shipping Progress Bar for WooCommerce' ) . '&tab=search&type=term' ) ); ?>" class="button button-secondary">
						<?php echo esc_html__( 'Explore Shiplume Progress Bar', 'sojlo' ); ?> &rarr;
					</a>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Render one rule row.
	 *
	 * @param string                                                           $name Option name.
	 * @param int                                                              $i    Row index.
	 * @param array{scope: string, target: int, min: int, max: int, step: int} $rule Rule data.
	 */
	private function render_rule_row( string $name, int $i, array $rule ): void {
		$is_global = 'global' === $rule['scope'];
		?>
		<tr class="minimum-rule-row">
			<td>
				<select
					name="<?php echo esc_attr( $name ); ?>[rules][<?php echo esc_attr( (string) $i ); ?>][scope]"
					class="minimum-rule-scope"
					aria-label="<?php esc_attr_e( 'Rule scope', 'sojlo' ); ?>"
				>
					<?php foreach ( $this->scope_choices() as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $rule['scope'], $value ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</td>
			<td>
				<input
					type="number"
					name="<?php echo esc_attr( $name ); ?>[rules][<?php echo esc_attr( (string) $i ); ?>][target]"
					value="<?php echo esc_attr( (string) $rule['target'] ); ?>"
					min="0"
					step="1"
					class="small-text minimum-rule-target"
					aria-label="<?php esc_attr_e( 'Target product or category ID', 'sojlo' ); ?>"
					<?php disabled( $is_global, true ); ?>
				/>
			</td>
			<td>
				<input type="number" min="0" step="1" class="small-text"
					name="<?php echo esc_attr( $name ); ?>[rules][<?php echo esc_attr( (string) $i ); ?>][min]"
					value="<?php echo esc_attr( (string) $rule['min'] ); ?>"
					aria-label="<?php esc_attr_e( 'Minimum quantity', 'sojlo' ); ?>" />
			</td>
			<td>
				<input type="number" min="0" step="1" class="small-text"
					name="<?php echo esc_attr( $name ); ?>[rules][<?php echo esc_attr( (string) $i ); ?>][max]"
					value="<?php echo esc_attr( (string) $rule['max'] ); ?>"
					aria-label="<?php esc_attr_e( 'Maximum quantity', 'sojlo' ); ?>" />
			</td>
			<td>
				<input type="number" min="0" step="1" class="small-text"
					name="<?php echo esc_attr( $name ); ?>[rules][<?php echo esc_attr( (string) $i ); ?>][step]"
					value="<?php echo esc_attr( (string) $rule['step'] ); ?>"
					aria-label="<?php esc_attr_e( 'Step quantity', 'sojlo' ); ?>" />
			</td>
			<td>
				<button type="button" class="button minimum-remove-rule">
					<?php esc_html_e( 'Remove', 'sojlo' ); ?>
				</button>
			</td>
		</tr>
		<?php
	}

	/**
	 * Render a single message text field row.
	 *
	 * @param string $name   Option name.
	 * @param string $key    Message key.
	 * @param string $label  Field label.
	 * @param string $tokens Comma-separated available tokens.
	 */
	private function render_message_field( string $name, string $key, string $label, string $tokens ): void {
		// The stored text, with the translated default as placeholder: prefilling
		// the default would store it on save and freeze one language.
		$stored = get_option( Settings::OPTION, array() );
		$value  = is_array( $stored ) ? (string) ( $stored[ $key ] ?? '' ) : '';
		?>
		<tr>
			<th scope="row">
				<label for="minimum_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			</th>
			<td>
				<input
					type="text"
					id="minimum_<?php echo esc_attr( $key ); ?>"
					name="<?php echo esc_attr( $name ); ?>[<?php echo esc_attr( $key ); ?>]"
					value="<?php echo esc_attr( $value ); ?>"
					placeholder="<?php echo esc_attr( (string) ( Settings::defaults()[ $key ] ?? '' ) ); ?>"
					class="large-text"
				/>
				<p class="description">
					<?php
					printf(
						/* translators: %s: list of available replacement tokens. */
						esc_html__( 'Available tokens: %s', 'sojlo' ),
						'<code>' . esc_html( $tokens ) . '</code>',
					);
					?>
				</p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Currency symbol for display next to the order-total field.
	 */
	private function currency_symbol(): string {
		if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
			return html_entity_decode( get_woocommerce_currency_symbol() );
		}

		return '';
	}

	/**
	 * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
	 */
	public function add_privacy_policy_content(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		wp_add_privacy_policy_content(
			'Sojlo - Minimum Order for WooCommerce',
			wp_kses_post(
				wpautop(
					sprintf(
						/* translators: %s: link to the privacy notice */
						__( 'What this plugin stores and sends is described at %s.', 'sojlo' ),
						'<a href="https://plogins.com/sojlo/privacy/">plogins.com/sojlo/privacy/</a>'
					)
				)
			)
		);
	}
}
