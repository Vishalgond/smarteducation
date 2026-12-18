/**
 * lof-swatch-renderer
 *
 * @copyright Copyright © 2020 Landofcoder. All rights reserved.
 * @author    landofcoder@gmail.com
 */
 define([
    'jquery',
    'mage/translate',
    'underscore',
    'Magento_Customer/js/customer-data',
    'Magento_Catalog/js/price-utils',
    'Magento_Swatches/js/swatch-renderer'
], function ($, $t, _, CustomerData, priceUtils) {
    'use strict';
    $.widget('lofGridView.SwatchRenderer', $.mage.SwatchRenderer, {
        quoteOptions: {
            processStart: null,
            processStop: null,
            bindSubmit: true,
            miniquoteSelector: '[data-block="miniquote"]',
            messagesSelector: '[data-placeholder="messages"]',
            productStatusSelector: '.stock.available',
            addToCartButtonSelector: '.action.toquote',
            addToCartButtonDisabledClass: 'disabled',
            addToCartButtonTextWhileAdding: '',
            addToCartButtonTextAdded: '',
            addToCartButtonTextDefault: '',
            quoteFormUrl: null,
        },

        _create: function () {
            this._super();
            this.formContainer = this.element.parents('#product_addtocart_form');

            return this;
        },

        /**
         * Render swatch options by part of config
         *
         * @param config
         * @param controlId
         * @param active
         * @returns {string}
         * @private
         */
        _RenderSwatchOptions: function (config, controlId, active) {
            var optionConfig = this.options.jsonSwatchConfig[config.id],
                optionClass = this.options.classes.optionClass,
                sizeConfig = this.options.jsonSwatchImageSizeConfig,
                moreLimit = parseInt(this.options.numberToShow, 10),
                moreClass = this.options.classes.moreButton,
                moreText = this.options.moreButtonText,
                countAttributes = 0,
                activeClass = '',
                html = '';

            if (!this.options.jsonSwatchConfig.hasOwnProperty(config.id)) {
                return '';
            }

            $.each(config.options, function (index) {
                var id,
                    type,
                    value,
                    thumb,
                    label,
                    width,
                    height,
                    attr,
                    swatchImageWidth,
                    swatchImageHeight;

                if (!optionConfig.hasOwnProperty(this.id)) {
                    return '';
                }

                // Add more button
                if (moreLimit === countAttributes++) {
                    html += '<a href="#" class="' + moreClass + '"><span>' + moreText + '</span></a>';
                }

                id = this.id;
                type = parseInt(optionConfig[id].type, 10);
                value = optionConfig[id].hasOwnProperty('value') ?
                    $('<i></i>').text(optionConfig[id].value).html() : '';
                thumb = optionConfig[id].hasOwnProperty('thumb') ? optionConfig[id].thumb : '';
                width = _.has(sizeConfig, 'swatchThumb') ? sizeConfig.swatchThumb.width : 110;
                height = _.has(sizeConfig, 'swatchThumb') ? sizeConfig.swatchThumb.height : 90;
                label = this.label ? $('<i></i>').text(this.label).html() : '';
                attr =
                    ' id="' + controlId + '-item-' + id + '"' +
                    ' attribute-id="' + config.id + '"' +
                    ' attribute-value="' + id + '"' +
                    ' index="' + index + '"' +
                    ' aria-checked="false"' +
                    ' aria-describedby="' + controlId + '"' +
                    ' tabindex="0"' +
                    ' data-option-type="' + type + '"' +
                    ' data-option-id="' + id + '"' +
                    ' data-option-label="' + label + '"' +
                    ' aria-label="' + label + '"' +
                    ' data-option-tooltip-thumb="' + thumb + '"' +
                    ' data-option-tooltip-value="' + value + '"' +
                    ' role="option"' +
                    ' data-thumb-width="' + width + '"' +
                    ' data-thumb-height="' + height + '"';

                attr += thumb !== '' ? ' data-option-tooltip-thumb="' + thumb + '"' : '';
                attr += value !== '' ? ' data-option-tooltip-value="' + value + '"' : '';

                swatchImageWidth = _.has(sizeConfig, 'swatchImage') ? sizeConfig.swatchImage.width : 30;
                swatchImageHeight = _.has(sizeConfig, 'swatchImage') ? sizeConfig.swatchImage.height : 20;

                if (!this.hasOwnProperty('products') || this.products.length <= 0) {
                    attr += ' data-option-empty="true"';
                }
                if (active) {
                    activeClass = ' active';
                } else {
                    activeClass = ' inactive';
                }
                if (type === 0) {
                    // Text
                    html += '<div class="' + optionClass + activeClass + ' text" ' + attr + '>'
                        + (value ? value : label) +
                        '</div>';
                } else if (type === 1) {
                    // Color
                    html += '<div class="' + optionClass + activeClass + ' color" ' + attr +
                        ' style="background: ' + value +
                        ' no-repeat center; background-size: initial;">' + '' +
                        '</div>';
                } else if (type === 2) {
                    // Image
                    html += '<div class="' + optionClass + activeClass + ' image" ' + attr +
                        ' style="background: url(' + value + ') no-repeat center; background-size: initial;width:' +
                        swatchImageWidth + 'px; height:' + swatchImageHeight + 'px">' + '' +
                        '</div>';
                } else if (type === 3) {
                    // Clear
                    html += '<div class="' + optionClass + activeClass + '" ' + attr + '></div>';
                } else {
                    // Default
                    html += '<div class="' + optionClass + activeClass + '" ' + attr + '>' + label + '</div>';
                }
            });

            return html;
        },

        /**
         * Render controls
         *
         * @private
         */
        _RenderControls: function () {
            var widget = this,
                classes = this.options.classes,
                container = this.element.find('#lofcgv-product-attribute-table>tbody'),
                inactiveContainer = this.formContainer.find('#lofcgv-product-attribute-inactive'),
                showTooltip = this.options.showTooltip;

            widget.optionsMap = {};

            $.each(this.options.jsonConfig.attributes, function () {
                var item = this;

                widget.optionsMap[item.id] = {};

                // Aggregate options array to hash (key => value)
                $.each(item.options, function () {
                    if (this.products.length > 0) {
                        widget.optionsMap[item.id][this.id] = {
                            price: parseInt(
                                widget.options.jsonConfig.optionPrices[this.products[0]].finalPrice.amount,
                                10
                            ),
                            products: this.products
                        };
                    }
                });
            });

            if (!_.isEmpty(this.options.childData.configurableDropDown)) {
                _.each(this.options.childData.configurableDropDown, function (attribute) {
                    var row = '<div><div class="lof-dropdown-title required"><span><b>' + attribute.label + '</b></span></div>',
                        controlLabelId = 'data-option-label-' + attribute.code + '-' + attribute.id,
                        options = widget._RenderSwatchOptions(attribute, controlLabelId, false);


                    if (options === '') {
                        options = '<div class="lof-cgv-dropdown-control"><select name="super_attribute[' + attribute.id + ']"' +
                            'data-selector="super_attribute[' + attribute.id + ']"' +
                            'id="attribute' + attribute.id + '" class="super-attribute-select">' +
                            '<option value="">'+$.mage.__('Choose an Option...')+'</option>';
                        _.each(attribute.options, function (option) {
                            options += '<option value="' + option.id + '" data-option-id="' + option.id + '">' + option.label + '</option>';
                        });
                        options += '</select></div>';
                    }

                    row += '<div class="' + classes.attributeClass + ' ' + attribute.code + '" attribute-id="'
                        + attribute.id + '" attribute-code="' + attribute.code + '">' + options + '</div></div>';
                    inactiveContainer.append(row);
                });
            } else {
                this.formContainer.find('#lofcgv-product-attribute-table').css('display', 'block');
                _.each(this.options.childData.childProducts, function (product, productId) {
                    widget._getActiveAttribute(product, productId, widget);
                    widget._CheckOutStock(widget, productId);
                });

                widget._CheckColumn(widget);
            }


            // Connect Tooltip
            if (showTooltip === 1) {
                container.find('[data-option-type="1"], [data-option-type="2"], [data-option-type="0"], [data-option-type="3"]').SwatchRendererTooltip();
            }

            // Hide all elements below more button
            $('.' + classes.moreButton).nextAll().hide();

            // Handle events like click or change
            widget._EventListener();

            // Rewind options
            widget._Rewind(container);

            //Emulate click on all swatches from Request
            widget._EmulateSelected($.parseQuery());
            widget._EmulateSelected(widget._getSelectedAttributes());
        },

        /**
         * Check Qty product
         *
         * @param $widget
         * @param productId
         * @private
         */
        _CheckOutStock: function ($widget, productId) {
            var outProduct = $widget.options.childData.outProduct[productId],
                isBackorders,
                itemEl;

            if (typeof outProduct !== 'undefined') {
                isBackorders = outProduct.value.isBackorders;
                itemEl = $('#lofcgv-product-attribute-table tr[product-id="' + productId + '"]');
                if (!isBackorders) {
                    itemEl.find('.lofcgv-qty').css('pointer-events', 'none');
                    itemEl.find('input').attr('disabled', 'true');
                }
            }
        },

        /**
         * Check display
         *
         * @param $widget
         * @private
         */
        _CheckColumn: function ($widget) {
            var tableEl = $widget.formContainer.find('#lofcgv-product-attribute-table'),
                pc = $widget.options.childData.config.columnDesktop,
                mobile = $widget.options.childData.config.columnMobile,
                tablet = $widget.options.childData.config.columnTablet,
                width = window.screen.width;

            if (width < 480) {
                tableEl.css('overflow', 'overlay');
                _.each(mobile, function (index) {
                    $widget.formContainer.find('#lofcgv-product-attribute-table tr th[data-index="' + index + '"]').attr('data-collapsed', index);
                })
                $widget._HideColumn($widget, mobile);
            } else if (width < 768) {
                tableEl.css('overflow', 'overlay');
                _.each(tablet, function (index) {
                    $widget.formContainer.find('#lofcgv-product-attribute-table tr th[data-index="' + index + '"]').attr('data-collapsed', index);
                })
                $widget._HideColumn($widget, tablet);
            } else {
                if ($widget.formContainer.find('#lof-gridview-popup #lofcgv-product-attribute-table').length > 0) {
                    tableEl.css('overflow', 'auto');
                } else {
                    tableEl.css('overflow', '');
                }
                _.each(pc, function (index) {
                    $widget.formContainer.find('#lofcgv-product-attribute-table tr th[data-index="' + index + '"]').attr('data-collapsed', index);
                })
                $widget._HideColumn($widget, pc);
            }
        },

        /**
         * Hide columns
         *
         * @param $widget
         * @param display
         * @private
         */
        _HideColumn: function ($widget, display) {
            var formContainer = $widget.formContainer;
            if (!_.isEmpty(display) && display != '') {
                formContainer.find('#lofcgv-product-attribute-table th').css('display', '');
                _.each(display, function (columnId) {
                    formContainer.find('#lofcgv-product-attribute-table th[data-collapsed="' + columnId + '"]').css('display', 'none');

                    if (columnId == 0) {
                        formContainer.find('.lofcgv-stock').css('display', 'none');
                    }
                    if (columnId == 1) {
                        formContainer.find('.lofcgv-sku').css('display', 'none');
                    }
                    if (columnId == 2) {
                        formContainer.find('.lofcgv-subtotal').css('display', 'none');
                    }
                    if (columnId == 3) {
                        formContainer.find('.lofcgv-price').css('display', 'none');
                    }
                    if (columnId == 4) {
                        formContainer.find('.lofcgv-icon-hot-price').css('display', 'none');
                    }
                    if (columnId == 5) {
                        formContainer.find('.lofcgv-special-price').css('display', 'none');
                    }
                });
            }
        },

        /**
         * Event listener
         *
         * @private
         */
        _EventListener: function () {
            var $widget = this,
                options = this.options.classes,
                summary = $widget.formContainer.find('#lofcgv-summary'),
                formContainer = $widget.formContainer,
                inputQty = $widget.formContainer.find('input.lofcgv-number-input').val(),
                addCartBt = $widget.formContainer.find('#product-addtocart-button'),
                addQuoteBt = $widget.formContainer.find('#product-addtoquote-button'),
                subtotal = $widget.formContainer.find('.lofcgv-subtotal span'),
                target;

            addCartBt.attr('disabled', 'disabled');
            if (addQuoteBt.length) {
                addQuoteBt.attr('disabled', 'disabled');
            }
            subtotal.text($widget.getFormattedPrice(0));
            $(subtotal).keyup(function () {
                if (inputQty !== 0) {
                    addCartBt.removeAttr('disabled');
                    if (addQuoteBt.length) {
                        addQuoteBt.removeAttr('disabled');
                    }
                }
            });

            $widget.element.on('click', '.' + options.optionClass, function () {
                return $widget._OnClick($(this), $widget);
            });

            formContainer.find('#lofcgv-product-attribute-inactive').on('click', '.' + options.optionClass, function () {
                return $widget._OnInActiveClick($(this), $widget);
            });

            formContainer.find('#lofcgv-product-attribute-inactive').on('change', '.super-attribute-select', function () {
                return $widget._OnInActiveSelect($(this), $widget);
            });

            summary.on('click', '.lofcgv-icon-refresh', function () {
                return $widget._ResetAll($widget);
            });

            formContainer.find('#lofcgv-product-attribute-inactive').on('change', '.super-attribute-select', function () {
                return $widget._OnInActiveSelect($(this), $widget);
            });


            summary.on('click', '.lofcgv-icon-remove', function () {
                return $widget._RemoveItem($(this), $widget);
            });

            $widget.element.on('click', '.lofcgv-number-min', function () {
                return $widget._OnIncClick($(this), $widget);
            });

            $widget.element.on('mouseover', '.lofcgv-icon-hot-price', function () {
                return $widget._OverTierPrice($(this), $widget);
            });

            $widget.element.on('mouseout', '.lofcgv-icon-hot-price', function () {
                return $widget._OutTierPrice($(this));
            });

            $widget.element.on('click', '.lofcgv-number-max', function () {
                return $widget._OnDecClick($(this), $widget);
            });

            $widget.element.on('focusin', 'input', function () {
                $(this).data('val', $(this).val());
            }).on('change', 'input.lofcgv-number-input', function () {
                return $widget._KeyupChange($(this), $widget);
            });

            formContainer.find('.product-options-bottom').on('click', '#product-addtocart-button', function () {
                this.setAttribute('disabled', 'disabled');
                $('#product-addtocart-button span').text($t('Adding...'));
                return $widget._AddProductToCart($widget);
            });

            formContainer.find('.product-options-bottom').on('click', '#product-addtoquote-button.add-multi-to-quote', function () {
                var $el = $(this);
                var $form = $el.closest('form');
                $form.submit(function(e){
                    e.preventDefault();
                });
                this.setAttribute('disabled', 'disabled');
                $('#product-addtoquote-button span').text($t('Adding...'));
                return $widget._AddProductToQuote($widget, $form);
            });

            $widget.element.on('change', '.' + options.selectClass, function () {
                return $widget._OnChange($(this), $widget);
            });

            $widget.element.on('click', '.' + options.moreButton, function (e) {
                e.preventDefault();
                return $widget._OnMoreClick($(this));
            });

            $widget.element.on('keydown', function (e) {
                if (e.which === 13) {
                    target = $(e.target);

                    if (target.is('.' + options.optionClass)) {
                        return $widget._OnClick(target, $widget);
                    } else if (target.is('.' + options.selectClass)) {
                        return $widget._OnChange(target, $widget);
                    } else if (target.is('.' + options.moreButton)) {
                        e.preventDefault();

                        return $widget._OnMoreClick(target);
                    }
                }
            });

            formContainer.find('.lofcgv-number-input').keypress(function (e) {
                if (!(e.which >= 48 && e.which <= 57)) {
                    return false;
                }
            });
        },

        /**
         * Add product to cart
         *
         * @param $widget
         * @private
         */
        _AddProductToCart: function ($widget) {
            var url = $widget.options.childData.config.url,
                storeId = $widget.options.childData.config.storeId,
                items = [];

            _.each($('#lofcgv-product-detail-table .lofcgv-child-product'), function (item) {
                var productId = item.getAttribute('product-id'),
                    configurableProductId = $('#product_addtocart_form input[name="product"]').val(),
                    attributes = $(item).find('td.attributes .swatch-option'),
                    attributeValues = [],
                    attributeId,
                    attributeValue,
                    product;

                _.each(attributes, function (attribute) {
                    attributeId = attribute.getAttribute('attribute-id');
                    attributeValue = attribute.getAttribute('attribute-value');
                    attributeValues.push({
                        attributeId: attributeId,
                        attributeValue: attributeValue
                    });
                });
                product = {
                    configurableProductId: configurableProductId,
                    id: productId,
                    attributes: attributeValues,
                    qty: $('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text()
                };

                items.push(product);
            });

            $.ajax({
                url: url,
                type: "POST",
                showLoader: true,
                data: {
                    items: items,
                    storeId: storeId
                },
                success: function () {
                    CustomerData.reload(['cart'], false);
                    $widget._ResetAll($widget);
                    $('.lofcgv-number-input').val(0);
                    if ($('#lof-gridview-popup .mfp-close').length > 0) {
                        $.magnificPopup.close();
                    }
                    $('#product-addtocart-button span').text($t('Added'));
                },
                complete: function () {
                    $('#product-addtocart-button span').text($t('Add to Cart'));
                }
            });
        },

        /**
         * Add product to cart
         *
         * @param $widget
         * @param form
         * @private
         */
        _AddProductToQuote: function ($widget, form) {
            var url = $widget.options.childData.config.quoteUrl,
                storeId = $widget.options.childData.config.storeId,
                items = [];

            _.each($('#lofcgv-product-detail-table .lofcgv-child-product'), function (item) {
                var productId = item.getAttribute('product-id'),
                    configurableProductId = $('#product_addtocart_form input[name="product"]').val(),
                    attributes = $(item).find('td.attributes .swatch-option'),
                    attributeValues = [],
                    attributeId,
                    attributeValue,
                    product;

                _.each(attributes, function (attribute) {
                    attributeId = attribute.getAttribute('attribute-id');
                    attributeValue = attribute.getAttribute('attribute-value');
                    attributeValues.push({
                        attributeId: attributeId,
                        attributeValue: attributeValue
                    });
                });
                product = {
                    configurableProductId: configurableProductId,
                    id: productId,
                    attributes: attributeValues,
                    qty: $('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text()
                };

                items.push(product);
            });

            var self = this;
            $(self.quoteOptions.miniquoteSelector).trigger('contentLoading');
            self.disableAddToCartButton(form);

            $.ajax({
                url: url,
                type: "POST",
                showLoader: true,
                data: {
                    items: items,
                    storeId: storeId
                },
                success: function (res) {
                    $widget._ResetAll($widget);
                    $('.lofcgv-number-input').val(0);
                    if ($('#lof-gridview-popup .mfp-close').length > 0) {
                        $.magnificPopup.close();
                    }
                    $('#product-addtocart-button span').text($t('Added'));

                    if (self.isLoaderEnabled()) {
                        $('body').trigger(self.options.processStop);
                    }

                    if (res.backUrl) {
                        window.location = res.backUrl;
                        return;
                    }

                    if (res.messages) {
                        $(self.options.messagesSelector).html(res.messages);
                    }

                    if (res.minicart) {
                        $(self.options.miniquoteSelector).replaceWith(res.minicart);
                        $(self.options.miniquoteSelector).trigger('contentUpdated');
                    }

                    self.enableAddToCartButton(form);
                },
                complete: function () {
                    $('#product-addtocart-button span').text($t('Add to Quote'));
                }
            });
        },

        isLoaderEnabled: function() {
            return this.quoteOptions.processStart && this.quoteOptions.processStop;
        },

        disableAddToCartButton: function(form) {
            var addToCartButtonTextWhileAdding = this.quoteOptions.addToCartButtonTextWhileAdding || $t('Adding...');
            var addToCartButton = $(form).find(this.quoteOptions.addToCartButtonSelector);
            addToCartButton.addClass(this.quoteOptions.addToCartButtonDisabledClass);
            addToCartButton.find('span').text(addToCartButtonTextWhileAdding);
            addToCartButton.attr('title', addToCartButtonTextWhileAdding);
        },

        enableAddToCartButton: function(form) {
            var addToCartButtonTextAdded = this.quoteOptions.addToCartButtonTextAdded || $t('Added');
            var self = this,
                addToCartButton = $(form).find(this.quoteOptions.addToCartButtonSelector);

            addToCartButton.find('span').text(addToCartButtonTextAdded);
            addToCartButton.attr('title', addToCartButtonTextAdded);

            setTimeout(function() {
                var addToCartButtonTextDefault = self.quoteOptions.addToCartButtonTextDefault || $t('Add to Quote');
                addToCartButton.removeClass(self.quoteOptions.addToCartButtonDisabledClass);
                addToCartButton.find('span').text(addToCartButtonTextDefault);
                addToCartButton.attr('title', addToCartButtonTextDefault);
            }, 1000);
        },

        /**
         * Remove a item in detail
         *
         * @param $this
         * @param $widget
         * @private
         */
        _RemoveItem: function ($this, $widget) {
            var productId = $this.parent().parent().attr('product-id'),
                product = $widget.options.childData.childProducts[productId],
                totalQtyEl = $('.lofcgv-summary-qty'),
                totalSumEl = $('.lofcgv-summary-sum'),
                qty = Number($this.parent().children('.lofcgv-qty').text()),
                inputEl = $widget.element.find('input[product-id=' + productId + ']'),
                newQtyValue,
                newTotalValue;

            // remove and change in detail
            $this.parent().parent().remove();
            newQtyValue = Number(totalQtyEl.text()) - qty;
            totalQtyEl.text(newQtyValue);
            newTotalValue = Number(totalSumEl.text()) - qty * Number(product.price);
            totalSumEl.text(newTotalValue);

            // change in attribute table
            inputEl.val(0);
            $('#subtotal-' + productId).text($widget.getFormattedPrice(0));
            $widget._UpdateQty($widget);
        },

        /**
         * Reset All Item
         *
         * @private
         */
        _ResetAll: function ($widget) {
            $widget.formContainer.find('.lofcgv-child-product').remove();
            $widget.formContainer.find('.lofcgv-subtotal span').text($widget.getFormattedPrice(0));
            $widget.formContainer.find('.lofcgv-qty .lofcgv-number-input').val(0);
            $widget._UpdateQty($widget);
        },

        /**
         * get a product price
         *
         * @param $widget
         * @param productId
         * @param qty
         * @returns {PaymentCurrencyAmount}
         * @private
         */
        _GetPrice: function ($widget, productId, qty) {
            var outProduct, tierPriceAll, finalPrice;

            if (typeof qty === 'undefined') {
                outProduct = $widget.options.childData.outProduct[productId];

                if (typeof outProduct !== 'undefined') {
                    return Number(outProduct.value.price);
                }
                return $widget.options.jsonConfig.optionPrices[productId].finalPrice.amount;
            }

            if (typeof $widget.options.jsonConfig.optionPrices[productId] !== 'undefined') {
                tierPriceAll = $widget.options.jsonConfig.optionPrices[productId].tierPrices;
                finalPrice = $widget.options.jsonConfig.optionPrices[productId].finalPrice.amount;
                if (!_.isEmpty(tierPriceAll)) {
                    _.some(tierPriceAll, function (tierPrice) {
                        if (qty >= tierPrice.qty) {
                            finalPrice = tierPrice.price;
                        } else {
                            return true;
                        }
                    });
                }
                $widget.formContainer.find('#lofcgv-product-attribute-table')
                    .find('tr[product-id="' + productId + '"] .lofcgv-price .lofcgv-unit-price')
                    .text(
                        $widget.getFormattedPrice(finalPrice)
                    );
            } else {
                finalPrice = $widget.options.childData.childProducts[productId].price;
            }

            return finalPrice;

        },

        /**
         * Get all product price
         *
         * @param $widget
         * @param productId
         * @returns {*}
         * @private
         */
        _GetAllPrice: function ($widget, productId) {
            var outProduct = $widget.options.childData.outProduct[productId],
                price;


            if (typeof outProduct !== 'undefined') {
                price = Number(outProduct.value.price);
                return {
                    oldPrice: {amount: price},
                    finalPrice: {amount: price}

                };
            }

            return $widget.options.jsonConfig.optionPrices[productId];
        },

        /**
         * Input change
         *
         * @param $this
         * @param $widget
         * @param status
         * @private
         */
        _KeyupChange: function ($this, $widget, status) {
            var qty = Number($this.val()),
                productId = $this.attr('product-id'),
                oldQty = Number($this.data('value')),
                subtotal = $widget.formContainer.find('#subtotal-' + productId),
                productPrice = $widget._GetPrice($widget, productId, qty);

            if (qty < 0) {
                subtotal.html($widget.getFormattedPrice(0));
                $this.val(0);
            } else {
                subtotal.html($widget.getFormattedPrice(qty * productPrice));
                if (typeof status === "undefined") {
                    $widget._ChangeDetail($this, $widget, oldQty < qty);
                } else {
                    $widget._ChangeDetail($this, $widget, status);
                }
            }
        },

        /**
         * Event mouseover in Tier Price
         *
         * @param $this
         * @param $widget
         * @private
         */
        _OverTierPrice: function ($this, $widget) {
            var productId = $this.parent().parent().attr('product-id'),
                allPrice = $widget._GetAllPrice($widget, productId),
                html = '<div class="lofcpv-tooltip">';

            _.each(allPrice.tierPrices, function (tierPrice) {
                html += '<p>' + 'Buy ' + tierPrice.qty + ' for ' + $widget.getFormattedPrice(tierPrice.price)
                    + ' each and <b> save ' + tierPrice.percentage + '%' + '</b></p>';
            });
            html += '</div>';
            $this.parent().append(html);
        },
        _OutTierPrice: function ($this) {
            $this.parent().find('.lofcpv-tooltip').remove();
        },

        /**
         * Click to Inc
         *
         * @param $this
         * @param $widget
         * @private
         */
        _OnIncClick: function ($this, $widget) {
            var input = $this.parent().parent().find('.lofcgv-number-input'),
                old = Number(input.val());

            input.val(old + 1);
            $widget._KeyupChange(input, $widget, true);
        },

        /**
         * Click to dec
         *
         * @param $this
         * @param $widget
         * @private
         */
        _OnDecClick: function ($this, $widget) {
            var input = $this.parent().parent().find('.lofcgv-number-input'),
                old = Number(input.val());

            input.val(old - 1);
            $widget._KeyupChange(input, $widget, false);
        },

        /**
         * update Item to detail
         *
         * @param $this
         * @param $widget
         * @param status
         * @private
         */
        _ChangeDetail: function ($this, $widget, status) {
            var input = $this.parent().parent().find('.lofcgv-number-input'),
                productId = input.attr('product-id'),
                product = $widget.options.childData.all[productId],
                old = Number(input.val()),
                productHtml,
                attributes;

            if (old >= 1) {
                if (status) {
                    productHtml = '<tr class="lofcgv-child-product" product-id="' + productId + '"><td>'
                        + product.sku + '</td>';
                    attributes = '<td class="attributes">';
                    _.each(product, function (attribute) {
                        var controlLabelId = 'data-option-label-' + attribute.code + '-' + attribute.id,
                            options = $widget._RenderSwatchOptions(attribute, controlLabelId, false);

                        if (options === '' && attribute instanceof Object) {
                            options = '<div id="data-option-label-size-' + attribute.id + '-item-' + attribute.options[0].id + '" class="swatch-option" attribute-id="' + attribute.id + '" attribute-value="' + attribute.options[0].id + '" data-option-id="' + attribute.options[0].id + '">' + attribute.options[0].label + '</div>';
                        }

                        attributes += options;
                    });
                    productHtml += attributes + '</td><td class="lofcgv-qty">' + old + '</td>'
                        + '<td>' +
                        '<div class="lofcgv-icon-remove"></div>' +
                        '</td></tr>';
                    if ($('.lofcgv-child-product[product-id="' + productId + '"]').length < 1) {
                        $widget.formContainer.find('#lofcgv-product-detail-table').append(productHtml);
                    } else {
                        $('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text(old);
                    }
                } else {
                    $widget.formContainer.find('#lofcgv-product-detail-table')
                        .find('[product-id=' + productId + ']')
                        .children('.lofcgv-qty')
                        .html(old);
                }
            } else {
                $widget.formContainer.find('#lofcgv-product-detail-table').find('[product-id=' + productId + ']').remove();
            }
            $widget._UpdateQty($widget);
        },

        /**
         * Update Total
         *
         * @param $widget
         * @private
         */
        _UpdateQty: function ($widget) {
            var detailQty = $widget.formContainer.find('.lofcgv-summary-qty'),
                detailSum = $widget.formContainer.find('.lofcgv-summary-sum'),
                addCartBt = $widget.formContainer.find('#product-addtocart-button'),
                addQuoteBt = $widget.formContainer.find('#product-addtoquote-button'),
                isShowDetail = $widget.options.childData.config.isShowTotalSummary;
            detailQty.text(0);
            detailSum.text(0);
            _.each($widget.formContainer.find('#lofcgv-product-detail-table').find('tbody>tr'), function (trEl) {
                var productId = trEl.getAttribute('product-id'),
                    qty = Number($('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text()),
                    price = $widget._GetPrice($widget, productId, qty),
                    total = Number(detailQty.text()),
                    sum = Number(detailSum.text());

                detailQty.text(total + qty);
                detailSum.text(sum + qty * price);
            });
            detailSum.text($widget.getFormattedPrice(detailSum.text()));
            if (Number(detailQty.text()) > 0) {
                if (isShowDetail) {
                    $widget.formContainer.find('#lofcgv-summary').css('display', 'block');
                }

                addCartBt.removeAttr('disabled');
                if (addQuoteBt.length) {
                    addQuoteBt.removeAttr('disabled');
                }
            } else {
                $widget.formContainer.find('#lofcgv-summary').css('display', 'none');
                addCartBt.attr('disabled', 'disabled');
                if (addQuoteBt.length) {
                    addQuoteBt.attr('disabled', 'disabled');
                }
            }
        },

        /**
         * Event for swatch options
         *
         * @param {Object} $this
         * @param {Object} $widget
         * @private
         */
        _OnClick: function ($this, $widget) {
            var $parent = $this.parents('.' + $widget.options.classes.attributeClass),
                $wrapper = $this.parents('.' + $widget.options.classes.attributeOptionsWrapper),
                $label = $parent.find('.' + $widget.options.classes.attributeSelectedOptionLabelClass),
                attributeId = $parent.attr('attribute-id'),
                productId = $this.parent().parent().attr('product-id'),
                productPrice = $widget._GetPrice(
                    $widget,
                    productId,
                    $('.lofcgv-number-input[product-id="' + productId + '"]').val()
                ),
                optionSelected = $('.' + $widget.options.classes.optionClass + '.active'),
                $input = $parent.find('.' + $widget.options.classes.attributeInput);
            if ($widget.inProductList) {
                $input = $widget.productForm.find(
                    '.' + $widget.options.classes.attributeInput + '[name="super_attribute[' + attributeId + ']"]'
                );
            }

            if ($this.hasClass('disabled')) {
                return;
            }

            if (optionSelected.hasClass('selected')) {
                optionSelected.removeClass('selected');
            }

            $widget.formContainer.find('.normal-price .price-label').text($t('Unit Price'));
            $widget.formContainer.find('.normal-price .price-wrapper .price')
                .text($widget.getFormattedPrice(productPrice));

            $parent.attr('option-selected', $this.data('option-id')).find('.selected').removeClass('selected');
            $label.text($this.attr('data-option-label'));
            $input.val($this.data('option-id'));
            $input.attr('data-attr-name', this._getAttributeCodeById(attributeId));
            $this.addClass('selected');
            $widget._toggleCheckedAttributes($this, $wrapper);


            $widget._loadMedia($this, $parent);
            $input.trigger('change');
        },

        _OnInActiveSelect: function ($this, $widget) {
            var $parent = $this.parents('.' + $widget.options.classes.attributeClass),
                optionId = [],
                tableEl = $widget.formContainer.find('#lofcgv-product-attribute-table'),
                attributeId = $this.parents('.swatch-attribute').attr('attribute-id'),
                outProducts = $widget.options.childData.outProduct,
                productActives = [],
                showTooltip = this.options.showTooltip,
                container = $widget.formContainer.find('#lofcgv-product-attribute-table>tbody'),
                products = [],
                currentProduct = [],
                $input = $parent.find('.' + $widget.options.classes.attributeInput),
                show = true,
                options = {},
                productSuccess = {};



            optionId[attributeId] = $this.children("option:selected").val();

            if ($this.children("option:selected").val()) {
                $this.parent().parent().attr('option-selected', $this.children("option:selected").val());
            } else {
                $this.parent().parent().removeAttr('option-selected');
            }

            if ($widget.formContainer.find('#lofcgv-product-attribute-inactive > div').length >= 1) {
                $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.swatch-attribute').each(function () {
                    if (!$(this).is('[option-selected]')) {
                        show = false;
                        return false;
                    }
                });
            }

            if (show) {
                tableEl.css('display', 'block');
            }

            if ($widget.formContainer.find('#lofcgv-product-attribute-inactive > div').length >= 1) {
                $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('div').each(function () {
                    if ($(this).is('[option-selected]')) {
                        options[$(this).attr('attribute-id')] = $(this).attr('option-selected');
                    }
                });
            }

            _.each(this.options.childData.configurableDropDown, function (attribute) {
                _.each(attribute.options, function (option) {
                    _.each(options, function (v, k) {
                        if (attribute.id === k && option.id === v) {
                            currentProduct.push(option.products);
                        }
                    });
                    if (!(optionId.indexOf(option.id) < 0)) {
                        _.each(outProducts, function (outProduct, outProductId) {
                            if (outProduct['attribute'][attribute.code]['options'][0]['id'] === option.id) {
                                option.products.push(outProductId);
                            }
                        });
                        products.push(option.products);
                    }
                });
            });

            _.each(currentProduct, function (product) {
                if (_.isEmpty(productActives)) {
                    productActives = product;
                } else {
                    productActives = _.intersection(productActives, product);
                }
            });


            // reset attribute table
            container.empty();

            if (_.isEmpty(productActives)) {
                tableEl.css('display', 'none');
            } else if (!_.isEmpty(productActives) && show) {
                _.each(this.options.childData.childProducts, function (productActive, productId) {
                    if (!(productActives.indexOf(productId) < 0)) {
                        productSuccess[productId] = productActive;
                    }
                });

                // render item
                _.each(productSuccess, function (product, productId) {
                    $widget._getActiveAttribute(product, productId, $widget);
                    $widget._CheckOutStock($widget, productId);
                    _.each($widget.formContainer.find('.lofcgv-child-product'), function (productDetail) {
                        var inputEl, qty, price;

                        if (productDetail.getAttribute('product-id') === productId) {
                            inputEl = $widget.element.find('input[product-id=' + productId + ']');
                            qty = Number($('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text());
                            price = $widget._GetPrice($widget, productId, qty);
                            inputEl.val(qty);
                            $widget.element.find('tr[product-id="' + productId + '"] .lofcgv-subtotal').text(
                                $widget.getFormattedPrice(qty * price)
                            );
                            $widget._UpdateQty($widget);
                        }
                    });
                });
                $widget._CheckColumn($widget);
                $widget._loadMedia($this, $parent, currentProduct);
            } else {
                tableEl.css('display', 'none');
            }

            if (showTooltip === 1) {
                // Connect Tooltip
                container
                    .find('[data-option-type="1"], [data-option-type="2"],' +
                        ' [data-option-type="0"], [data-option-type="3"]')
                    .SwatchRendererTooltip();
            }

            $widget._Rebuild();
            $input.trigger('change');
            if ($widget.formContainer.find('#lofcgv-product-attribute-inactive > div').length > 1 && $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.swatch-option').length > 0) {
                $widget._OnInActiveClick($('.' + this.options.classes.optionClass + '.selected'), $widget, true);
            }
        },

        /**
         *
         * @param $this
         * @param $widget
         * @param reset
         * @private
         */
        _OnInActiveClick: function ($this, $widget, reset = false) {
            var $parent = $this.parents('.' + $widget.options.classes.attributeClass),
                $wrapper = $this.parents('.' + $widget.options.classes.attributeOptionsWrapper),
                $label = $parent.find('.' + $widget.options.classes.attributeSelectedOptionLabelClass),
                attributeId = $parent.attr('attribute-id'),
                showTooltip = this.options.showTooltip,
                optionId = [],
                products = [],
                currentProduct = [],
                container = $widget.formContainer.find('#lofcgv-product-attribute-table>tbody'),
                tableEl = $widget.formContainer.find('#lofcgv-product-attribute-table'),
                outProducts = $widget.options.childData.outProduct,
                $input = $parent.find('.' + $widget.options.classes.attributeInput),
                optionClass,
                productActives = [],
                show = true,
                options = {},
                productSuccess = {};

            if ($this.hasClass('disabled')) {
                return;
            }

            if ($this.hasClass('selected') && !reset) {
                $parent.removeAttr('option-selected').find('.selected').removeClass('selected');
                $input.val('');
                $label.text('');
                $this.attr('aria-checked', false);
            } else {
                $parent.attr('option-selected', $this.data('option-id')).find('.selected').removeClass('selected');
                $label.text($this.attr('data-option-label'));
                $input.val($this.data('option-id'));
                $input.attr('data-attr-name', this._getAttributeCodeById(attributeId));
                $this.addClass('selected');
                $widget._toggleCheckedAttributes($this, $wrapper);
            }

            $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.selected').each(function () {
                optionId[this.parentElement.getAttribute('attribute-id')] = this.getAttribute('data-option-id');
            });

            if ($widget.formContainer.find('#lofcgv-product-attribute-inactive > div').length >= 1) {
                $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.swatch-attribute').each(function () {
                    if (!$(this).is('[option-selected]')) {
                        show = false;
                        return false;
                    }
                });
            }

            if (show) {
                tableEl.css('display', 'block');
            }

            if ($widget.formContainer.find('#lofcgv-product-attribute-inactive > div').length >= 1) {
                $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('div').each(function () {
                    if ($(this).is('[option-selected]')) {
                        options[$(this).attr('attribute-id')] = $(this).attr('option-selected');
                    }
                });
            }

            _.each(this.options.childData.configurableDropDown, function (attribute) {
                _.each(attribute.options, function (option) {
                    _.each(options, function (v, k) {
                        if (attribute.id === k && option.id === v) {
                            currentProduct.push(option.products);
                        }
                    });
                    if (!(optionId.indexOf(option.id) < 0)) {
                        _.each(outProducts, function (outProduct, outProductId) {
                            if (outProduct['attribute'][attribute.code]['options'][0]['id'] === option.id) {
                                option.products.push(outProductId);
                            }
                        });
                        products.push(option.products);
                    }
                });
            });

            _.each(currentProduct, function (product) {
                if (_.isEmpty(productActives)) {
                    productActives = product;
                } else {
                    productActives = _.intersection(productActives, product);
                }
            });

            // reset attribute table
            container.empty();

            if (!_.isEmpty(productActives) && show) {
                _.each(this.options.childData.childProducts, function (productActive, productId) {
                    if (!(productActives.indexOf(productId) < 0)) {
                        productSuccess[productId] = productActive;
                    }
                });

                // render item
                _.each(productSuccess, function (product, productId) {
                    $widget._getActiveAttribute(product, productId, $widget);
                    $widget._CheckOutStock($widget, productId);
                    _.each($widget.formContainer.find('.lofcgv-child-product'), function (productDetail) {
                        var inputEl, qty, price;

                        if (productDetail.getAttribute('product-id') === productId) {
                            inputEl = $widget.element.find('input[product-id=' + productId + ']');
                            qty = Number($('.lofcgv-child-product[product-id="' + productId + '"] .lofcgv-qty').text());
                            price = $widget._GetPrice($widget, productId, qty);
                            inputEl.val(qty);
                            $widget.element.find('tr[product-id="' + productId + '"] .lofcgv-subtotal').text(
                                $widget.getFormattedPrice(qty * price)
                            );
                            $widget._UpdateQty($widget);
                        }
                    });
                });
                $widget._CheckColumn($widget);
                $widget._loadMedia($this, $parent);
            } else {
                tableEl.css('display', 'none');
            }

            // Connect Tooltip
            if (showTooltip === 1) {
                container
                    .find('[data-option-type="1"], [data-option-type="2"],' +
                        ' [data-option-type="0"], [data-option-type="3"]')
                    .SwatchRendererTooltip();
            }

            $widget._Rebuild();
            $input.trigger('change');
        },

        /**
         * get attribute html
         *
         * @param product
         * @param productId
         * @param widget
         * @private
         */
        _getActiveAttribute: function (product, productId, widget) {
            var row = '<tr product-id="' + productId + '">',
                classes = widget.options.classes,
                container = widget.formContainer.find('#lofcgv-product-attribute-table>tbody'),
                controlLabelId,
                options, allPrice, oldPrice, finalPrice, style, tierPrice, specialPrice;


            _.each(product, function (item, key) {
                if (typeof item === 'object') {
                    controlLabelId = 'data-option-label-' + item.code + '-' + item.id;
                    options = widget._RenderSwatchOptions(item, controlLabelId, true);

                    if (options === '') {
                        options = '<div class="swatch-option" id="data-option-label-size-' + item.id + '-item-' + item.options[0].id + '" attribute-id="' + item.id + '" attribute-value="' + item.options[0].id + '" data-option-id="' + item.options[0].id + '">' + item.options[0].label + '</div>';
                    }

                    row += '<td class="' + classes.attributeClass +
                        '" attribute-id="' + item.id + '" attribute-code="' + item.code + '" >' + options + '</td>';
                } else if (key === 'price') {
                    allPrice = widget._GetAllPrice(widget, productId);
                    oldPrice = allPrice.oldPrice.amount;
                    finalPrice = widget.getFormattedPrice(widget._GetPrice(widget, productId));
                    style = '';
                    tierPrice = '';
                    specialPrice = '';

                    if (allPrice.finalPrice.amount !== oldPrice) {
                        specialPrice = '<br><span class="lofcgv-special-price">'
                            + widget.getFormattedPrice(oldPrice) + '</span>';
                        style = 'style="color: #f11919"';
                    }
                    if (!_.isEmpty(allPrice.tierPrices)) {
                        tierPrice = '<div class="lofcgv-icon-hot-price"></div>';
                    }
                    row += '<td class="lofcgv-' + key + '"><span class="lofcgv-unit-price" ' + style + '>'
                        + finalPrice + '</span>' + tierPrice + specialPrice + '</td>';
                } else if (key !== 'isBackorders') {
                    row += '<td class="lofcgv-' + key + '">' + item + '</td>';
                }
            });
            row += '</tr>';
            container.append(row);
        },

        /**
         * Get selected product list
         *
         * @returns {Array}
         * @private
         */
        _CalcProducts: function ($skipAttributeId) {
            var $widget = this,
                products = [];

            // Generate intersection of products
            $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.' + $widget.options.classes.attributeClass + '[option-selected]').each(function () {
                var id = $(this).attr('attribute-id'),
                    option = $(this).attr('option-selected');

                if ($skipAttributeId !== undefined && $skipAttributeId === id) {
                    return;
                }

                if (!$widget.optionsMap.hasOwnProperty(id) || !$widget.optionsMap[id].hasOwnProperty(option)) {
                    return;
                }

                if (products.length === 0) {
                    products = $widget.optionsMap[id][option].products;
                } else {
                    products = _.intersection(products, $widget.optionsMap[id][option].products);
                }
            });

            return products;
        },

        getFormattedPrice: function (price) {
            return priceUtils.formatPrice(price);
        },

        _Rebuild: function () {
            var $widget = this,
                controls = $widget.formContainer.find('#lofcgv-product-attribute-inactive').find('.' + $widget.options.classes.attributeClass + '[attribute-id]'),
                selected = controls.filter('[option-selected]');

            // Enable all options
            $widget._Rewind(controls);

            // done if nothing selected
            if (selected.length <= 0) {
                return;
            }

            // Disable not available options
            controls.each(function () {
                var $this = $(this),
                    id = $this.attr('attribute-id'),
                    products = $widget._CalcProducts(id);

                if (selected.length === 1 && selected.first().attr('attribute-id') === id) {
                    return;
                }

                $this.find('[data-option-id]').each(function () {
                    var $element = $(this),
                        option = $element.data('option-id');

                    if (!$widget.optionsMap.hasOwnProperty(id) || !$widget.optionsMap[id].hasOwnProperty(option) ||
                        $element.hasClass('selected') ||
                        $element.is(':selected')) {
                        return;
                    }

                    if (_.intersection(products, $widget.optionsMap[id][option].products).length <= 0) {
                        $element.attr('disabled', true).addClass('disabled');
                    }
                });
            });
        },


        /**
         * Sorting images array
         *
         * @private
         */
        _sortImages: function (images) {
            return _.sortBy(images, function (image) {
                return image.position;
            });
        },

        _ProductMediaCallback: function ($this, $main, response, isProductViewExist) {
            var $widget = this,
                images = [],
                support = function (e) {
                    return e.hasOwnProperty('large') && e.hasOwnProperty('medium') && e.hasOwnProperty('small');
                };

            if (_.size($widget) < 1 || !support(response)) {
                this.updateBaseImage(this.options.mediaGalleryInitial, $main, isProductViewExist);

                return;
            }

            images.push(
                {
                    full: response.large,
                    img: response.large,
                    thumb: response.small,
                    isMain: true
                }
            );

            if (response.hasOwnProperty('gallery')) {
                $.each(response.gallery, function () {
                    if (!support(this) || response.large === this.large) {
                        return;
                    }
                    images.push(
                        {
                            full: this.large,
                            img: this.medium,
                            thumb: this.small
                        }
                    );
                });
            }

            this.updateBaseImage(images, $main, isProductViewExist);
        },


        updateBaseImage: function (images, context, isProductViewExist) {
            if (this.options.magentoVersion >= '2.1.0') {
                var justAnImage = images[0],
                    updateImg,
                    imagesToUpdate,
                    gallery = context.find(this.options.mediaGallerySelector).data('gallery'),
                    item;

                if (isProductViewExist) {
                    imagesToUpdate = images.length ? this._setImageType($.extend(true, [], images)) : [];

                    if (this.options.onlyMainImg === "true") {
                        updateImg = imagesToUpdate.filter(function (img) {
                            return img.isMain;
                        });
                        item = updateImg.length ? updateImg[0] : imagesToUpdate[0];
                        gallery.updateDataByIndex(0, item);

                        gallery.seek(1);
                    } else {
                        imagesToUpdate = this._setImageIndex(imagesToUpdate);
                        gallery.updateData(imagesToUpdate);
                        $(this.options.mediaGallerySelector).AddFotoramaVideoEvents();
                    }
                } else if (justAnImage && justAnImage.img) {
                    context.find('.product-image-photo').attr('src', justAnImage.img);
                }
            } else {
                var justAnImage = images[0];

                if (isProductViewExist) {
                    context
                        .find('[data-gallery-role=gallery-placeholder]')
                        .data('gallery')
                        .updateData(images);
                } else if (justAnImage && justAnImage.img) {
                    context.find('.product-image-photo').attr('src', justAnImage.img);
                }
            }
        },

        _setImageIndex: function (images) {
            var length = images.length,
                i;

            for (i = 0; length > i; i++) {
                images[i].i = i + 1;
            }

            return images;
        },


        _setImageType: function (images) {
            var initial = this.options.mediaGalleryInitial[0].img;

            if (images[0].img === initial) {
                images = $.extend(true, [], this.options.mediaGalleryInitial);
            } else {
                images.map(function (img) {
                    img.type = 'image';
                });
            }

            return images;
        },

        _XhrKiller: function () {
            var $widget = this;

            if ($widget.xhr !== undefined && $widget.xhr !== null) {
                $widget.xhr.abort();
                $widget.xhr = null;
            }
        },

        _loadMedia: function ($this, $parent, currentProduct) {
            var $widget = this,
                attributes = {},
                productId = 0,
                mediaCallData,
                mediaCacheKey,
                isProductViewExist = $('body.catalog-product-view').size() > 0,
                $main = isProductViewExist ? this.element.parents('.column.main') : this.element.parents('.product-item-info'),
                mediaSuccessCallback = function (data) {
                    if (!(mediaCacheKey in $widget.options.mediaCache)) {
                        $widget.options.mediaCache[mediaCacheKey] = data;
                    }
                    $widget._ProductMediaCallback($this, $main, data, isProductViewExist);
                },
                images;


            //select image modification properties
            if (_.isEmpty(this.options.childData.configurableDropDown)) {
                // get productId & attributeId from type swatches
                productId = $this.parent().parent().attr('product-id');
                attributes[$parent.attr('attribute-code')] = $parent.attr('attribute-id')
            } else {
                productId = currentProduct[0];
                attributes[$this.parents('.swatch-attribute').attr('attribute-code')] = $this.parents('.swatch-attribute').attr('attribute-id')
            }

            mediaCallData = {
                'product-id': productId,
                'attributes': attributes
            };
            mediaCacheKey = JSON.stringify(mediaCallData);

            if (this.options.useAjax) {
                if (mediaCacheKey in $widget.options.mediaCache) {
                    mediaSuccessCallback($widget.options.mediaCache[mediaCacheKey]);
                } else {
                    mediaCallData.isAjax = true;
                    $widget._XhrKiller();
                    // $widget._EnableProductMediaLoader($this);
                    $widget.xhr = $.ajax(
                        {
                            url: $widget.options.mediaCallback,
                            cache: true,
                            type: 'GET',
                            dataType: 'json',
                            data: mediaCallData,
                            success: mediaSuccessCallback
                        }
                    )
                        .done(function () {
                            $widget._XhrKiller();
                        });
                }
            } else {
                images = $widget.options.jsonConfig.images[productId];
                if (!images) {
                    images = $widget.options.mediaGalleryInitial;
                }
                $widget.updateBaseImage($widget._sortImages(images), $main, isProductViewExist);
            }
        },

    });
    return $.lofGridView.SwatchRenderer;
})
