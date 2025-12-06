$(document).on('change', '.checked-checkbox', function(){
	
	const total = $('[data-cb]').length;
	const checked = $('[data-cb]:checked').length;
	const indeterminate = checked > 0 && checked !== total;

	$('#checkedAll').toggleClass('indeterminate', indeterminate);
	$('#checkedAll').toggleClass('active', total === checked);
	$('.checked-delete-all').toggleClass('active', checked > 0);
})

document.addEventListener('click', function(e){
	const label = e.target.closest('[data-action="deleteAll"]');

	if (label) {
		const action = JItemActionBasket.prototype.action.toUpperCase();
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
					action: JItemActionBasket.prototype.action.toLowerCase(),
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
				}
			});	
		}
	}
});

$(function(){
	
	const dynamicMask = IMask(
      document.getElementById('order_customer_contacts'),
      {
        mask: [
          {
            mask: '+{7} (000) 000-00-00'
          },
          {
            mask: /^\S*@?\S*$/
          }
        ]
      }
    ).on('accept', function() {
      // document.getElementById('dynamic-value').innerHTML = dynamicMask.masked.unmaskedValue || '-';
    });
	
})