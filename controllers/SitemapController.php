<?php
class CuratescapeSeo_SitemapController extends Omeka_Controller_AbstractActionController
{
	public function indexAction()
	{
		$this->_helper->viewRenderer->setNoRender();
		$this->getResponse()->setHeader('Content-Type', 'application/xml; charset=utf-8');

		$db = get_db();
		$xml = new SimpleXMLElement(
			'<?xml version="1.0" encoding="UTF-8"?>'
			. '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>'
		);

		// Homepage
		$this->_addUrl($xml, WEB_ROOT . '/');
		
		// Items
		if($items = $this->_fetchColumns('Item', array('public' => 1), array('id', 'modified'))) {
			if($db->getTable('Tag')->count(array('type' => 'Item', 'public' => 1))) {
				$this->_addUrl($xml, WEB_ROOT . '/items/tags');
				// Curatescape Tag Enhancements
				if (plugin_is_active('CuratescapeTagEnhancements')) {
					if ($enhancements = $this->_fetchColumns('CuratescapeTagEnhancement', array('is_published' => 1), array('tag_name', 'slug'))) {
						foreach ($enhancements as $enhancement) {
							$this->_addUrl($xml, $enhancement['slug']
								? WEB_ROOT . '/tag/' . $enhancement['slug']
								: WEB_ROOT . '/items/browse?' . http_build_query(array('tags' => $enhancement['tag_name'])));
						}
					}
				}
			}
			// Geolocation
			if (plugin_is_active('Geolocation')) {
				if($this->_hasLocationItems()){
					$this->_addUrl($xml, WEB_ROOT . '/items/map');
				}
			}
			$this->_addUrl($xml, WEB_ROOT . '/items/browse');
			foreach ($items as $item) {
				$this->_addUrl($xml, WEB_ROOT . '/items/show/' . $item['id'], $item['modified']);
			}
		}

		// Collections
		if ($collections = $this->_fetchColumns('Collection', array('public' => 1), array('id', 'modified'))) {
			$this->_addUrl($xml, WEB_ROOT . '/collections/browse');
			foreach($collections as $collection){
				$this->_addUrl($xml, WEB_ROOT . '/collections/show/' . $collection['id'], $collection['modified']);
			}
		}
		
		// Exhibits
		if (plugin_is_active('ExhibitBuilder')) {
			if ($exhibits = $this->_fetchColumns('Exhibit', array('public' => 1), array('slug', 'modified'))) {
				$this->_addUrl($xml, WEB_ROOT . '/exhibits/browse');
				foreach ($exhibits as $exhibit) {
					$this->_addUrl($xml, WEB_ROOT . '/exhibits/show/' . $exhibit['slug'], $exhibit['modified']);
				}
			}
		}

		// Simple Pages
		if (plugin_is_active('SimplePages')) {
			if($pages = $this->_fetchColumns('SimplePagesPage', array('is_published' => 1), array('slug'))){
				foreach ($pages as $page) {
					$this->_addUrl($xml, WEB_ROOT . '/' . $page['slug']);
				}
			}
		}

		// Tours
		if (plugin_is_active('Curatescape')) {
			if($tours = $this->_fetchColumns('CuratescapeTour', array('public' => 1), array('id', 'modified'))) {
				$this->_addUrl($xml, WEB_ROOT . '/tours/browse');
				foreach ($tours as $tour) {
					$this->_addUrl($xml, WEB_ROOT . '/tours/show/' . $tour['id'], $tour['modified']);
				}
			}
		}

		// Output
		echo $xml->asXML();
	}

	private function _fetchColumns($tableName, $params, $columns)
	{
		$db = get_db();
		$table = $db->getTable($tableName);
		$select = $table->getSelectForFindBy($params)
			->reset(Zend_Db_Select::COLUMNS)
			->columns($columns, $table->getTableAlias());
		return $db->fetchAll($select);
	}

	private function _hasLocationItems()
	{
		$db = get_db();
		$locationTable = $db->getTable('Location');
		$select = $locationTable->getSelectForCount()
			->where('items.public = 1');
		return (bool) $db->fetchOne($select);
	}

	private function _addUrl($xml, $loc, $lastmod = null)
	{
		$url = $xml->addChild('url');
		$url->addChild('loc', html_escape($loc));
		if ($lastmod) {
			$url->addChild('lastmod', date('Y-m-d', strtotime($lastmod)));
		}
	}
}