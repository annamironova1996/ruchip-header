		<?if($textPage):?>
		</div>
		</div>
		<?endif;?>
		<?$APPLICATION->IncludeComponent(
			"bitrix:main.include",
			"",
			Array(
				"AREA_FILE_RECURSIVE" => "Y",
				"AREA_FILE_SHOW" => "sect",
				"AREA_FILE_SUFFIX" => "bottom",
				"EDIT_TEMPLATE" => ""
			)
		);?>
	</main>
	<footer class="footer">
		<div class="container">
			<div class="footer-inner">
				<p class="footer-warning">
					<?$APPLICATION->IncludeFile(SITE_DIR."include/footer_text.php", Array(), Array(
							"MODE" => "php",
							"NAME" => "",
							"TEMPLATE" => "include_area.php",
						)
					);?>
				</p>
				<div class="">
					<img width="274" height="76" src="<?=SITE_TEMPLATE_PATH;?>/images/recaptcha_badge.png" alt="recaptcha_badge" />
				</div>
				<div class="footer-links" itemscope itemtype="http://schema.org/SiteNavigationElement">
					<a
						itemprop="url"
						href="/policy/"
						class="footer-link blue"
						>Политика конфиденциальности</a
					>
					<a
						itemprop="url"
						href="/sitemap/"
						class="footer-link blue"
						>Карта сайта</a
					>
				</div>
				<p class="footer-text">
					<?$APPLICATION->IncludeFile(SITE_DIR."include/dev.php", Array(), Array(
							"MODE" => "php",
							"NAME" => "",
							"TEMPLATE" => "include_area.php",
						)
					);?>
				</p>
				<p class="footer-text" itemscope itemtype="r">
					<?$APPLICATION->IncludeFile(SITE_DIR."include/copyright.php", Array(), Array(
							"MODE" => "php",
							"NAME" => "",
							"TEMPLATE" => "include_area.php",
						)
					);?>
					<meta itemprop="copyrightYear" content="<?=date("Y");?>">
					<meta itemprop="copyrightHolder" content="ООО «РУЧИП»">
				</p>
			</div>
		</div>
	</footer>
	<div class="background"></div>
	<?if(!checkIndexBot()):?><script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8" defer></script><?endif;?>
</body>
</html>