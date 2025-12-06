async function initMap(position, params) {
	await ymaps3.ready;

	const {
		YMap,
		YMapDefaultSchemeLayer,
		YMapMarker,
		YMapDefaultFeaturesLayer,
	} = ymaps3;

	let maps = document.querySelectorAll('[data-contacts_map]');
	for (let i = 0; i < maps.length; i++) {
		const map = new YMap(maps[i], {
			location: {
				center: position,
				zoom: 15,
			},
		});

		map.addChild(
			new YMapDefaultSchemeLayer({
				customization: customization,
			})
		);
		map.addChild(new YMapDefaultFeaturesLayer());

		const markerElement = document.createElement('div');
		markerElement.className = 'marker-class';
		markerElement.innerHTML =
			"<img src='"+arSiteOptions.SITE_TEMPLATE_PATH+"/images/icons/map-icon.svg'>";

		const marker = new YMapMarker(
			{
				coordinates: position,
			},
			markerElement
		);

		map.addChild(marker);
	}
}

(function(){
	BX.ready(function(){
		
		const node = BX('contactsMap');
		
		if(!node)
		{
			return;
		}
		
		const cood = node.getAttribute('data-location').split(',').reverse();
		
		initMap(cood, {});
	})
})()