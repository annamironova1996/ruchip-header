if (!funcDefined('showViewedItems')) {
	showViewedItems = function(block, cookieItems, config) {
		config = (typeof config === 'object' && config) ? config : {};
		config.SHOW_MEASURE = config.SHOW_MEASURE !== 'N' ? 'Y' : 'N';
		config.SHOW_BONUS = config.SHOW_BONUS !== 'Y' ? 'N' : 'Y';

		if (block) {			
			try {
				if (BX.Type.isObject(BX.Kdelo.Viewed)) {
					let bUseLazyload = typeof arSiteOptions === 'object' && arSiteOptions && arSiteOptions.USE_LAZY_LOAD === 'Y';
					let storageItems = BX.Kdelo.Viewed.getProducts();
					
					// remove some old items
					for (var i in cookieItems) {
						let productId = cookieItems[i].PRODUCT_ID;
						if(
							productId && 
							typeof storageItems[productId] == 'undefined'
						) {
							block.querySelector('.catalog-viewed__item[data-id="' + productId + '"]').remove();
						}
					}

					for (let productId in storageItems) {
						var item = block.querySelector('.watch-product__wrapper[data-id="' + productId + '"]');
						if (item) {
							let storageItem = storageItems[productId];
							let picture = {
								ID: false,
								SRC: arSiteOptions.SITE_TEMPLATE_PATH + '/images/noimage_product.png',
								ALT: storageItem.NAME,
								TITLE: storageItem.NAME,
							};
							if (typeof item.dataset.picture !== 'undefined') {
								picture = JSON.parse(item.dataset.picture);
							}
							const picture_alt = (picture.ALT.length ? picture.ALT : storageItem.NAME);
							const picture_title = (picture.TITLE.length ? picture.TITLE : storageItem.NAME);
							item.innerHTML = `<div class="watch-product">
                                <a title="${storageItem.NAME}" href="${storageItem.DETAIL_PAGE_URL}" class="watch-product__image">
                                    <img src="${picture.SRC}" alt="${picture_alt}" title="${picture_title}" />
                                </a>
                                <div class="watch-product__info">
                                    <a title="${storageItem.NAME}" href="${storageItem.DETAIL_PAGE_URL}" class="watch-product__title">
                                        ${storageItem.NAME}
                                    </a>
                                    <ul class="watch-product__list">
                                        <li>${storageItem.VENDOR}</li>
                                        <li>${storageItem.ART}</li>
                                    </ul>
                                </div>
                            </div>`;
						}
						else {
							// item not finded
							// may be if it`s new item (it`s detail page now)
							// or quantity limit
						}
					}
				}
			}
			catch (e) {
				console.error(e);
			}
		}
	}
}
