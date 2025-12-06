$(function(){
	
	$(document).on('change', '.checked-checkbox', function(){
		
		const total = $('[data-cb]').length;
		const checked = $('[data-cb]:checked').length;
		const indeterminate = checked > 0 && checked !== total;

		$('#checkedAll').toggleClass('indeterminate', indeterminate);
		$('#checkedAll').toggleClass('active', total === checked);
		$('.checked-delete-all').toggleClass('active', checked > 0);
	})
	
})

BX.addCustomEvent(
	'onCounterGoals',
	function (eventdata) {
		try {
			if (
				eventdata.goal &&
				eventdata.params &&
				eventdata.params.id &&
				(
					eventdata.goal === 'goal_wish_add' ||
					eventdata.goal === 'goal_wish_remove'
				)
			) {
				$('[data-loading]').addClass('sending');
				reloadFavorit();
			}
		}
		catch (e) {
			console.error(e);
		}
	}
);

document.addEventListener('click', function(e){
	const label = e.target.closest('[data-action="deleteAll"]');

	if (label) {
		const action = JItemActionFavorite.prototype.action.toUpperCase();
		const items = [];//Object.keys(arChipCounters[action].ITEMS);
		$('[data-cb]:checked').each((i, cb) => items.push(1*cb.value));
		
		if (
			typeofExt(arChipCounters) === 'object' &&
			typeofExt(arChipCounters[action]) === 'object' &&
			typeofExt(arChipCounters[action].ITEMS) === 'object'
		) {
			$('[data-loading]').addClass('sending');
			BX.ajax({
				url: JItemAction.prototype.requestUrl,
				data: {
					action: JItemActionFavorite.prototype.action.toLowerCase(),
					type: 'multiple',
					items: items,
					sessid: BX.bitrix_sessid(),
				},
				method: 'POST',
				dataType: 'json',
				async: true,
				onsuccess: function(data) {
					label.remove();
					arChipCounters[action].COUNT = data.count;

					reloadFavorit('.checked-products .container');
				}
			});	
		}
	}
});

function reloadFavorit(selector){
	const selectorNode = selector || '.checked-products .container';

	BX.ajax({
		url: location.href,
		data: {
			action: 'reload',
			ajax: 'y',
			sessid: BX.bitrix_sessid(),
		},
		method: 'POST',
		dataType: 'html',
		async: true,
		onsuccess: function(html) {
			var ob = BX.processHTML(html);

			const action = JItemActionFavorite.prototype.action.toUpperCase();
			if (arChipCounters[action].COUNT) {
				$(selectorNode).html(ob.HTML);
			}
			else {
				$('.js_clear_favorits').remove();
				$(selectorNode).closest('.js_append').html(ob.HTML);
			}

			JItemActionFavorite.markItems();
		}
	});
}
