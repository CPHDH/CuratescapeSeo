<?php
include 'functions.php';
class CuratescapeSeoPlugin extends Omeka_Plugin_AbstractPlugin{
	protected $_hooks = array(
		'admin_head',
		'config_form',
		'config',
		'define_routes',
		'upgrade',
		'initialize',
		'install',
		'public_head',
		'uninstall',
	);
	protected $_options = array(
		'curatescapeseo_sitemap' => 1,
		'curatescapeseo_meta_image' => null,
	);
	public function hookAdminHead($args)
	{
		if(
			is_current_url('/admin/plugins/config?name=CuratescapeSeo') ||
			is_current_url('/admin/plugins/config/name/CuratescapeSeo')
		){
			queue_css_file('seo-config', 'all', false, 'css', get_plugin_ini('CuratescapeSEO', 'version'));
		}
	}
	public function hookInitialize()
	{
		add_translation_source(dirname(__FILE__).'/languages');
	}
	public function hookInstall()
	{
		return $this->_installOptions();
	}
	public function hookUninstall()
	{
		return $this->_uninstallOptions();
	}
	public function hookUpgrade($args)
	{
		if (version_compare($args['old_version'], '1.1', '<')) {
			set_option('curatescapeseo_sitemap', 1);
		}
	}
	public function hookConfig()
	{
		set_option('curatescapeseo_sitemap', $_POST['curatescapeseo_sitemap']);
		set_option('curatescapeseo_meta_image', $_POST['curatescapeseo_meta_image']);
	}
	public function hookConfigForm()
	{
		// robots.txt is only read at the domain root (i.e. for subdirectory installs)
		$webRoot = parse_url(WEB_ROOT);
		$robotsUrl = $webRoot['scheme'].'://'.$webRoot['host'].(isset($webRoot['port']) ? ':'.$webRoot['port'] : '').'/robots.txt';
		?>
		<p class="intro"><?php echo __('To learn about Curatescape mobile apps for iOS and Android, visit %1$s. For support, create an account at %2$s.', '<a href="https://curatescape.org" target="_blank">curatescape.org</a>', '<a href="https://forum.curatescape.org" target="_blank">forum.curatescape.org</a>');?></p>
		<fieldset>
			<legend><?php echo __('Sitemap Settings'); ?></legend>
			<p><?php echo __('Use the following options to control the way your content is indexed by search engines. Refer to the <a target="_blank" href="https://omeka.org/classic/plugins/CuratescapeSeo/">plugin documentation</a> for additional details and frequently asked questions.');?></p>
			<!-- Sitemap -->
			<?php echo configFormCheckBox('curatescapeseo_sitemap', __('Sitemap'), __('If checked, this plugin will automatically generate <a target="_blank" href="%1$s">sitemap.xml</a> to tell search engines about the content on this site. It is recommended to add the following line to your <a target="_blank" href="%2$s">robots.txt</a> file: <br><code>Sitemap: %1$s</code>', WEB_ROOT.'/sitemap.xml', $robotsUrl));?>
		</fieldset>
		<fieldset>
			<legend><?php echo __('Preview Settings'); ?></legend>
			<p><?php echo __('Use the following options to control the way your content is represented on search engines and social media websites. Refer to the <a target="_blank" href="https://omeka.org/classic/plugins/CuratescapeSeo/">plugin documentation</a> for additional details and frequently asked questions.');?></p>
			<!-- Meta Image -->
			<?php echo configFormText('curatescapeseo_meta_image', __('Meta Image'), __('Enter the URL for a PNG or JPG file to serve as the fallback image to represent your site on social media and search engine results. Used only when there is not a content-related image available (for example, on the homepage and browse pages). Recommended dimensions: 1200px × 630px (1.91:1). Developers may refer to <a target="_blank" href="https://omeka.org/classic/plugins/CuratescapeSeo/">plugin documentation</a> for alternate theme-based method.'), __('Example: %s', WEB_ROOT.'/meta.png'));?>
		</fieldset>
		<?php
	}
	public function hookPublicHead($args)
	{
		return metaTags($args);
	}
	public function hookDefineRoutes($args)
	{
		if (is_admin_theme()) return;
		if (!get_option('curatescapeseo_sitemap')) return;
		$args['router']->addRoute(
			'curatescapeseo_sitemap',
			new Zend_Controller_Router_Route_Static(
				'sitemap.xml',
				array(
					'module' => 'curatescape-seo',
					'controller' => 'sitemap',
					'action' => 'index',
				)
			)
		);
	}
}
