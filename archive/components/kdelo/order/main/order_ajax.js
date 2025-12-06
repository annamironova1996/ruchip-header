BX.namespace("BX.Kdelo.Order");

(function () {
  "use strict";
  
	BX.Kdelo.Order = {
		initializePrimaryFields: function () {
			this.BXFormPosting = false;
			this.firstLoad = true;
			this.initialized = {};
			
			this.orderSaveAllowed = false;
		},
		
		init: function (parameters) {
			this.initializePrimaryFields();
			
			this.result = parameters.result || {};
			this.params = parameters.params || {};
			
			this.signedParamsString = parameters.signedParamsString || "";
			this.siteId = parameters.siteID || "";
			this.ajaxUrl = parameters.ajaxUrl || "";
			this.templateFolder = parameters.templateFolder || "";
			
			this.orderBlockNode = BX(parameters.orderBlockId);
			this.orderDataNode = BX(parameters.orderDataId);
			this.totalBlockNode = BX(parameters.totalBlockId);
			this.basketBlockNode = BX(parameters.basketBlockId);
			
			this.mainErrorsNode = BX("bx-soa-main-errors");
			
			this.initOrder = true;
			
			this.bindEvents();
			
			// this.orderBlockNode.removeAttribute("style");
			
			if (this.params.USE_ENHANCED_ECOMMERCE === "Y") {
				this.setAnalyticsDataLayer("checkout");
			}
			
		},
		
		bindEvents: function(){
			BX.addCustomEvent("onCounterProductAction", BX.delegate(function(params){
				if(params.type === 'change')
				{
					this.startLoader();
				}
			}, this));
			
			BX.addCustomEvent("onAjaxSuccess", BX.delegate(function(eventdata){
				if(eventdata.BASKET_REFRESHED === "Y")
				{	
					if(eventdata.count < 1)
					{
						window.location.reload();
						return;
					}
					
					if(eventdata.items)
					{
						let node, i;
						const ids = Object.keys(eventdata.items);
						const nodes = Array.prototype.slice.call(
							this.basketBlockNode.querySelectorAll('.checked-list .checked-cart')
						);
						
						for(i in nodes)
						{
							node = nodes[i];
							if(!ids.includes(node.getAttribute('data-id')))
							{
								node.remove();
							}
						}
					}
			
					this.sendRequest();
				}
			}, this));
			
			const form = BX("bx-soa-order-form");
			
			$(form).validate({
				ignore: ".ignore",
				submitHandler: (f) => {
					if ($(f).valid())
					{
						yaSendGoal('ORDER');
						this.allowOrderSave();
						this.doSaveAction();
					}
				},
				messages:{
					contact: {
						required: 'Введите email или телефон'
					},
					licenses_popup: {
						required : BX.message('JS_REQUIRED_LICENSES')
					}
				}
			});
		},
		
		doSaveAction: function () {
			if (this.isOrderSaveAllowed()) {
				this.reachGoal("order");
				this.sendRequest("saveOrderAjax");
			}
		},
		
		isOrderSaveAllowed: function () {
			return this.orderSaveAllowed === true;
		},

		allowOrderSave: function () {
			this.orderSaveAllowed = true;
		},

		disallowOrderSave: function () {
			this.orderSaveAllowed = false;
		},
		
		setAnalyticsDataLayer: function (action, id) {
		  if (!this.params.DATA_LAYER_NAME) return;

		  var info, i;
		  var products = [],
			dataVariant,
			item;

		  for (i in this.result.GRID.ROWS) {
			if (this.result.GRID.ROWS.hasOwnProperty(i)) {
			  item = this.result.GRID.ROWS[i];
			  dataVariant = [];

			  for (i = 0; i < item.data.PROPS.length; i++) {
				dataVariant.push(item.data.PROPS[i].VALUE);
			  }

			  products.push({
				id: item.data.PRODUCT_ID,
				name: item.data.NAME,
				price: item.data.PRICE,
				brand: (item.data[this.params.BRAND_PROPERTY + "_VALUE"] || "").split(", ").join("/"),
				variant: dataVariant.join("/"),
				quantity: item.data.QUANTITY,
			  });
			}
		  }

		  switch (action) {
			case "checkout":
			  info = {
				event: "checkout",
				ecommerce: {
				  checkout: {
					products: products,
				  },
				},
			  };
			  break;
			case "purchase":
			  info = {
				event: "purchase",
				ecommerce: {
				  purchase: {
					actionField: {
					  id: id,
					  revenue: this.result.TOTAL.ORDER_TOTAL_PRICE,
					  tax: this.result.TOTAL.TAX_PRICE,
					  shipping: this.result.TOTAL.DELIVERY_PRICE,
					},
					products: products,
				  },
				},
			  };
			  break;
		  }

		  window[this.params.DATA_LAYER_NAME] = window[this.params.DATA_LAYER_NAME] || [];
		  window[this.params.DATA_LAYER_NAME].push(info);
		},
		
		sendRequest: function (action, actionData) {
			let form;
			if (!this.startLoader()) return;
			
			this.firstLoad = false;
			
			BX.cleanNode(this.mainErrorsNode.querySelector(".alert.alert-danger"));
			this.mainErrorsNode.querySelector(".alert.alert-danger").style.display = 'none';
			
			action = BX.type.isNotEmptyString(action) ? action : "refreshOrderAjax";

			if (action === "saveOrderAjax")
			{
				form = BX("bx-soa-order-form");
				if (form) {
					form.querySelector("input[type=hidden][name=sessid]").value = BX.bitrix_sessid();
				}
				
				BX.ajax.submitAjax(BX("bx-soa-order-form"), {
					url: this.ajaxUrl,
					method: "POST",
					dataType: "json",
					data: {
						via_ajax: "Y",
						action: "saveOrderAjax",
						sessid: BX.bitrix_sessid(),
						SITE_ID: this.siteId,
						signedParamsString: this.signedParamsString,
					},
					onsuccess: BX.proxy(this.saveOrderWithJson, this),
					onfailure: BX.proxy(this.handleNotRedirected, this),
				});
				return;
			}
			
			BX.ajax({
				method: "POST",
				dataType: "json",
				url: this.ajaxUrl,
				data: this.getData(action, actionData),
				onsuccess: BX.delegate(function (result) {
					if (result.redirect && result.redirect.length)
					{
						document.location.href = result.redirect;
					}

					this.refreshOrder(result);
					
					this.endLoader();
				}, this),
				onfailure: BX.delegate(function () {
					this.endLoader();
				}, this),
			});
		},
		
		saveOrderWithJson: function (result)
		{
			var redirected = false;

			if(result.order.ERROR)
			{
				this.showErrors(result.order.ERROR, true, true);
			}
			
			if (result.order.REDIRECT_URL) {
			  if (this.params.USE_ENHANCED_ECOMMERCE === "Y") {
				this.setAnalyticsDataLayer("purchase", result.ID);
			  }

			  redirected = true;
			  location.href = result.order.REDIRECT_URL;
			}
			
			
			if (!redirected) {
				this.handleNotRedirected();
			}
		},
		
		handleNotRedirected: function () {
			this.endLoader();
			this.disallowOrderSave();
		},
		
		refreshOrder: function (result) {
			if (result.error) {
				this.showError(this.mainErrorsNode, result.error);
				this.animateScrollTo(this.mainErrorsNode, 800, 20);
			}
			
			this.result = result.result;
			
			this.initialized = {};

			this.couponsCustomInitialized = false;
			
			this.editTotal();
			
			return true;
		},
		
		editTotal: function()
		{
			if(!this.totalBlockNode) return;
			if(!this.result.TOTAL) return;
			
			this.totalBlockNode.querySelector('[data-entity="totalCount"]').innerHTML = this.result.TOTAL.PRODUCT_COUNT_FORMATTED;
			this.totalBlockNode.querySelector('[data-entity="totalQuantityCount"]').innerHTML = this.result.TOTAL.PRODUCT_QUANTITY_COUNT_FORMATTED;
		},
		
		getData: function (action, actionData) {
			var data = {
				order: this.getAllFormData(),
				sessid: BX.bitrix_sessid(),
				via_ajax: "Y",
				SITE_ID: this.siteId,
				signedParamsString: this.signedParamsString,
			};

			data[this.params.ACTION_VARIABLE] = action;

			return data;
		},
		
		getAllFormData: function () {
			var form = BX("bx-soa-order-form"),
				prepared = BX.ajax.prepareForm(form),
				i;

			for (i in prepared.data) {
				if (prepared.data.hasOwnProperty(i) && i == "") {
					delete prepared.data[i];
				}
			}

			return !!prepared && prepared.data ? prepared.data : {};
		},
			
		startLoader: function () {
			if (this.BXFormPosting === true) return false;
			
			BX.addClass(this.orderDataNode, 'sending');
			
			return true;
		},
		
		endLoader: function () {
			this.BXFormPosting = false;

			BX.removeClass(this.orderDataNode, 'sending');
		},
		
		showErrors: function (errors, scroll, showAll) {
		  var errorNode = this.orderBlockNode.querySelector("div.alert.alert-danger"),
				k,
				blockErrors;

		  BX.cleanNode(errorNode);

		  if (!errors || BX.util.object_keys(errors).length < 1) return;
		  
		  for (k in errors) {
			if (!errors.hasOwnProperty(k)) continue;

			blockErrors = errors[k];
			switch (k.toUpperCase()) {
			  case "MAIN":
				this.showError(this.mainErrorsNode, blockErrors);
				this.animateScrollTo(this.mainErrorsNode, 800, 20);
				scroll = false;
				break;
			}
		  }
		},
		
		showError: function (node, msg, border) {
			if (BX.type.isArray(msg)) msg = msg.join("<br>");
			
			const errorContainer = node.querySelector(".alert.alert-danger");
			let animate = true;
					
			if (errorContainer && msg.length)
			{
				BX.cleanNode(errorContainer);
				errorContainer.appendChild(BX.create("DIV", { html: msg }));

				if (animate)
				{
					errorContainer.style.opacity = 0;
					errorContainer.style.display = "";
					new BX.easing({
						duration: 300,
						start: { opacity: 0 },
						finish: { opacity: 100 },
						transition: BX.easing.makeEaseOut(BX.easing.transitions.quad),
						step: function (state) {
						errorContainer.style.opacity = state.opacity / 100;
						},
						complete: function () {
						errorContainer.removeAttribute("style");
						},
					}).animate();
				}
				else
					errorContainer.style.display = "";
			}
		},
		
		 reachGoal: function (goal, section) {
		  var counter = this.params.YM_GOALS_COUNTER || "",
			useGoals = this.params.USE_YM_GOALS == "Y" && typeof window["yaCounter" + counter] !== "undefined",
			goalId;

		  if (useGoals) {
			goalId = this.getGoalId(goal, section);
			window["yaCounter" + counter].reachGoal(goalId);
		  }
		},
		
		animateScrollTo: function (node, duration, shiftToTop) {
      if (!node) return;

      var scrollTop = BX.GetWindowScrollPos().scrollTop,
        orderBlockPos = BX.pos(this.orderBlockNode),
			ghostTop = BX.pos(node).top - (this.isMobile ? 50 : 0) - 100;

		  if (shiftToTop) ghostTop -= parseInt(shiftToTop);

		  /*
		  if (ghostTop + window.innerHeight > orderBlockPos.bottom)
			ghostTop = orderBlockPos.bottom - window.innerHeight + 17;
		  */
		  new BX.easing({
			duration: duration || 800,
			start: { scroll: scrollTop },
			finish: { scroll: ghostTop },
			transition: BX.easing.makeEaseOut(BX.easing.transitions.quad),
			step: BX.delegate(function (state) {
			  window.scrollTo(0, state.scroll);
			}, this),
		  }).animate();
		},
	}
  
})();