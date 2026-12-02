<?php
/**
 * Shared plan cart partial.
 * Expected variables injected by the including view:
 *   $planKey   – 'basic' | 'advance' | 'premium'
 *   $planLabel – 'Basic' | 'Advance' | 'Premium'
 *
 * Plus the normal cart variables from CartController:
 *   $cart, $userSession, $generalSettings, $productSettings
 */

$isSkillvationFamily = in_array($planKey, ['skillvation', 'skillvation-advance', 'skillvation-premium', 'skilllab', 'skilllab-advance', 'skilllab-premium'], true);

$planColors = [
    'basic'               => ['bg' => '#f0fdf4', 'border' => '#86efac', 'text' => '#166534', 'badge_bg' => '#dcfce7', 'badge_text' => '#15803d'],
    'advance'             => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'text' => '#1e40af', 'badge_bg' => '#dbeafe', 'badge_text' => '#1d4ed8'],
    'premium'             => ['bg' => '#fdf4ff', 'border' => '#d8b4fe', 'text' => '#6b21a8', 'badge_bg' => '#f3e8ff', 'badge_text' => '#7e22ce'],
    'skillvation'         => ['bg' => '#f0fdf4', 'border' => '#86efac', 'text' => '#166534', 'badge_bg' => '#dcfce7', 'badge_text' => '#15803d'],
    'skilllab'            => ['bg' => '#f0fdf4', 'border' => '#86efac', 'text' => '#166534', 'badge_bg' => '#dcfce7', 'badge_text' => '#15803d'],
    'skillvation-advance' => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'text' => '#1e40af', 'badge_bg' => '#dbeafe', 'badge_text' => '#1d4ed8'],
    'skilllab-advance'    => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'text' => '#1e40af', 'badge_bg' => '#dbeafe', 'badge_text' => '#1d4ed8'],
    'skillvation-premium' => ['bg' => '#fdf4ff', 'border' => '#d8b4fe', 'text' => '#6b21a8', 'badge_bg' => '#f3e8ff', 'badge_text' => '#7e22ce'],
    'skilllab-premium'    => ['bg' => '#fdf4ff', 'border' => '#d8b4fe', 'text' => '#6b21a8', 'badge_bg' => '#f3e8ff', 'badge_text' => '#7e22ce'],
];
$planIcons = [
    'basic'               => 'fa-cube',
    'advance'             => 'fa-cubes',
    'premium'             => 'fa-star',
    'skillvation'         => 'fa-graduation-cap',
    'skilllab'            => 'fa-graduation-cap',
    'skillvation-advance' => 'fa-cubes',
    'skilllab-advance'    => 'fa-cubes',
    'skillvation-premium' => 'fa-star',
    'skilllab-premium'    => 'fa-star',
];
$c  = $planColors[$planKey]  ?? $planColors['basic'];
$ic = $planIcons[$planKey]   ?? 'fa-cube';
?>

<div id="wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Plan banner -->
                <div style="background:<?= $c['bg'] ?>; border:1px solid <?= $c['border'] ?>; border-radius:10px; padding:14px 20px; margin:24px 0 16px; display:flex; align-items:center; gap:12px;">
                    <span style="background:<?= $c['badge_bg'] ?>; color:<?= $c['badge_text'] ?>; font-size:13px; font-weight:700; padding:4px 12px; border-radius:20px; border:1px solid <?= $c['border'] ?>; white-space:nowrap;">
                        <i class="fa <?= $ic ?>"></i>&nbsp; <?= esc($planLabel) ?>
                    </span>
                    <span style="font-size:14px; color:<?= $c['text'] ?>; font-weight:600;">
                        You are viewing the <strong><?= esc($planLabel) ?></strong> package. You can customize quantities or proceed directly.
                    </span>
                </div>
                <?php $labDesignNotice = session()->getFlashdata('lab_design_notice'); if (!empty($labDesignNotice)): ?>
                    <div style="margin:-12px 0 24px; padding:12px 18px; border-radius:10px; background:#eff6ff; border:1px solid #bfdbfe; color:#1e3a8a; font-size:14px; font-weight:600;">
                        <i class="fa fa-pencil-square-o"></i>&nbsp; <?= esc($labDesignNotice) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($cart) && !empty($cart->items)): ?>
                    <div class="shopping-cart">
                        <div class="row">

                            <!-- ── Left column: items ── -->
                            <div class="col-sm-12 col-lg-8">
                                <div class="left">
                                    <h1 class="cart-section-title"><?= trans("my_cart"); ?> (<?= esc($cart->num_items); ?>)</h1>

<style>
.shopping-cart .cart-item-card {
    display: block !important;
    width: 100% !important;
    float: none !important;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.shopping-cart .cart-item-card .cart-item-image {
    display: block !important;
    width: 80px !important;
    flex-shrink: 0;
}
.shopping-cart .cart-item-card .cart-item-details {
    display: block !important;
    flex: 1 1 auto;
    min-width: 0;
    padding: 0 !important;
}
.shopping-cart .cart-item-card .cart-item-quantity {
    display: flex !important;
    width: auto !important;
    padding-left: 0 !important;
}
.shopping-cart .cart-item-card .number-spinner { width: 116px; height: 38px; }
.shopping-cart .cart-item-card .number-spinner .input-group { height: 38px; }
.shopping-cart .cart-item-card .number-spinner button {
    height: 38px; width: 34px; padding: 0; line-height: 36px;
    border: 1px solid #cbd5e1; background: #f8fafc !important;
    color: #334155; font-weight: 700;
}
.shopping-cart .cart-item-card .number-spinner button:hover { background: #e2e8f0 !important; }
.shopping-cart .cart-item-card .number-spinner input {
    height: 38px; font-size: 14px; font-weight: 700;
    border-top: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1;
    border-left: none; border-right: none;
    padding: 0 4px !important; color: #1e293b;
}
@media (max-width: 991.98px) {
    .shopping-cart .right {
        margin-top: 24px !important;
        padding: 18px 16px !important;
    }
}
@media (max-width: 767.98px) {
    .shopping-cart,
    .shopping-cart .left,
    .shopping-cart .right {
        max-width: 100%;
        overflow-x: hidden;
    }
    .shopping-cart .cart-section-title {
        font-size: 20px !important;
        margin-bottom: 14px !important;
    }
    .shopping-cart .cart-item-card {
        padding: 14px;
        margin-bottom: 14px;
    }
    .shopping-cart .cart-item-top-row {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px !important;
    }
    .shopping-cart .cart-item-left {
        flex: 1 1 auto !important;
        width: 100% !important;
        align-items: flex-start !important;
        gap: 12px !important;
    }
    .shopping-cart .cart-item-card .cart-item-image {
        width: 68px !important;
    }
    .shopping-cart .cart-item-card .cart-item-image .product-image-box-sm {
        width: 68px !important;
        height: 68px !important;
    }
    .shopping-cart .cart-item-card .product-title a {
        font-size: 14.5px !important;
        line-height: 1.35;
        word-break: break-word;
    }
    .shopping-cart .cart-item-pricing-row {
        gap: 6px 12px !important;
    }
    .shopping-cart .cart-item-card .cart-item-actions-col {
        width: 100% !important;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px !important;
        margin-top: 4px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }
    .shopping-cart .bundle-items-container {
        padding: 10px !important;
    }
    .shopping-cart .cart-category-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .shopping-cart .cart-category-table-wrap table {
        min-width: 520px;
    }
    .shopping-cart .cart-discount-coupon {
        display: flex !important;
        gap: 8px;
        width: 100%;
    }
    .shopping-cart .cart-discount-coupon input {
        flex: 1 1 auto;
        min-width: 0;
    }
    .shopping-cart .cart-discount-coupon button {
        margin-left: 0 !important;
        flex-shrink: 0;
    }
}
.cart-cat-header-toggle:hover {
    background: #f1f5f9 !important;
}
.cart-cat-chevron.collapsed {
    transform: rotate(-90deg) !important;
}
.cart-item-select-chk {
    width: 17px !important;
    height: 17px !important;
    accent-color: #2563eb;
    cursor: default;
    display: inline-block !important;
    opacity: 1 !important;
    visibility: visible !important;
    vertical-align: middle;
    margin: 0 auto;
}
.cart-item-select-chk:disabled {
    cursor: not-allowed;
    accent-color: #16a34a;
    opacity: 0.95 !important;
}
.bundle-row-disabled {
    background: #f8fafc !important;
    opacity: 0.6;
}
</style>

                                    <?php if (!empty($cart->items)):
                                        foreach ($cart->items as $cartItem): 
                                            if ((int)($cartItem->quantity ?? 0) <= 0) {
                                                continue;
                                            }
                                        ?>

                                        <div class="item cart-item-card">
                                            <!-- Top Row -->
                                            <div class="cart-item-top-row d-flex flex-wrap align-items-center justify-content-between"
                                                 style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;
                                                        padding-bottom:<?= (!empty($cartItem->is_bundle) && (!empty($cartItem->bundle_categories) || !empty($cartItem->bundle_products))) ? '14px' : '0' ?>;
                                                        <?= (!empty($cartItem->is_bundle) && (!empty($cartItem->bundle_categories) || !empty($cartItem->bundle_products))) ? 'border-bottom:1px solid #f1f5f9;' : '' ?>">

                                                <!-- Left: image + metadata -->
                                                <div class="d-flex align-items-center cart-item-left" style="display:flex; align-items:center; gap:16px; flex:1 1 320px; min-width:0;">
                                                    <div class="cart-item-image">
                                                        <a href="<?= esc($cartItem->product_url); ?>">
                                                            <div class="product-image-box product-image-box-sm" style="width:80px; height:80px; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                                                                <img src="<?= getOrderImageUrl($cartItem->product_image_data, $cartItem->product_id); ?>"
                                                                     data-src="<?= getOrderImageUrl($cartItem->product_image_data, $cartItem->product_id); ?>"
                                                                     alt="<?= esc($cartItem->product_title); ?>"
                                                                     class="lazyload img-fluid img-product"
                                                                     style="width:100%; height:100%; object-fit:cover;">
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="cart-item-details">
                                                        <?php if ($cartItem->product_type == 'digital'): ?>
                                                            <div class="m-b-4">
                                                                <label class="badge badge-success-light badge-instant-download">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                                                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z"/>
                                                                    </svg>&nbsp;&nbsp;<?= trans("instant_download"); ?>
                                                                </label>
                                                            </div>
                                                        <?php endif; ?>

                                                        <div class="product-title" style="margin-bottom:4px;">
                                                            <a href="<?= esc($cartItem->product_url); ?>" style="font-size:16px; font-weight:700; color:#1e293b; text-decoration:none;">
                                                                <?= esc($cartItem->product_title); ?>
                                                            </a>
                                                        </div>

                                                        <?php if (!empty($cartItem->product_options_summary)): ?>
                                                            <div class="product-variant-info m-b-4"><?= $cartItem->product_options_summary; ?></div>
                                                        <?php endif; ?>

                                                        <div class="d-flex flex-wrap align-items-center" style="display:flex; flex-wrap:wrap; align-items:center; gap:8px 14px; margin-bottom:6px;">
                                                            <div class="badge badge-info-light" style="font-size:12px;">
                                                                <?= trans("seller"); ?>:&nbsp;<a href="<?= generateProfileUrl($cartItem->seller_slug); ?>"><?= esc($cartItem->seller_username); ?></a>
                                                            </div>
                                                            <?php if (empty($cartItem->is_stock_available)): ?>
                                                                <span class="badge badge-danger-light"><?= trans("out_of_stock"); ?></span>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="cart-item-pricing-row d-flex flex-wrap align-items-center" style="display:flex; flex-wrap:wrap; align-items:center; gap:8px 16px;">
                                                            <?php if ($cartItem->purchase_type != 'bidding'): ?>
                                                                <div class="d-inline-flex align-items-center" style="display:inline-flex; align-items:center; gap:6px;">
                                                                    <label style="font-size:14px; font-weight:600; color:#64748b; margin-bottom:0; white-space:nowrap;"><?= trans("unit_price"); ?>:</label>
                                                                    <span style="white-space:nowrap;">
                                                                        <?php if (!empty($cartItem->has_discount)): ?>
                                                                            <del style="font-size:14px; color:#94a3b8; font-weight:500; margin-right:4px; text-decoration:line-through;"><?= priceDecimal($cartItem->original_unit_price, $cart->currency_code); ?></del>
                                                                        <?php endif; ?>
                                                                        <strong class="lbl-price" style="font-size:16px; font-weight:700; color:#1e293b;"><?= priceDecimal($cartItem->unit_price, $cart->currency_code); ?></strong>
                                                                    </span>
                                                                </div>
                                                                <span class="d-none d-sm-inline" style="color:#cbd5e1; font-weight:300; font-size:16px; line-height:1;">|</span>
                                                            <?php endif; ?>
                                                            <div class="d-inline-flex align-items-center" style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:6px; max-width:100%;">
                                                                <label style="font-size:14px; font-weight:700; color:#334155; margin-bottom:0; white-space:nowrap;"><?= trans("total"); ?>:</label>
                                                                <span style="white-space:nowrap;">
                                                                    <?php if (!empty($cartItem->has_discount)): ?>
                                                                        <del style="font-size:15px; color:#94a3b8; font-weight:500; margin-right:6px; text-decoration:line-through;"><?= priceDecimal($cartItem->original_total_price, $cart->currency_code); ?></del>
                                                                    <?php endif; ?>
                                                                    <strong class="lbl-price" style="font-size:19px; font-weight:800; color:#1d4ed8;"><?= priceDecimal($cartItem->total_price, $cart->currency_code); ?></strong>
                                                                </span>
                                                                <?php if (!empty($cartItem->has_discount) && !empty($cartItem->discount_amount) && $cartItem->discount_amount > 0): ?>
                                                                    <span class="badge badge-success" style="background:#dcfce7; color:#15803d; font-size:11px; font-weight:700; border:1px solid #bbf7d0; padding:2px 6px; border-radius:4px; white-space:nowrap;">
                                                                        Save <?= priceDecimal($cartItem->discount_amount, $cart->currency_code); ?>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right: quantity + actions -->
                                                <div class="cart-item-actions-col d-flex align-items-center" style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
                                                    <div class="cart-item-quantity" style="display:flex; align-items:center;">
                                                        <?php if ($cartItem->purchase_type == 'bidding'): ?>
                                                            <span style="font-size:14px; font-weight:600; color:#334155;"><?= trans("quantity") . ': ' . esc($cartItem->quantity); ?></span>
                                                        <?php else:
                                                            if ($cartItem->product_type != 'digital'): ?>
                                                                <div class="number-spinner">
                                                                    <div class="input-group">
                                                                        <span class="input-group-btn">
                                                                            <button type="button" class="btn btn-default btn-spinner-minus" data-cart-item-id="<?= $cartItem->id; ?>" data-dir="dwn" style="border-radius:6px 0 0 6px;">-</button>
                                                                        </span>
                                                                        <input type="text" id="q-<?= $cartItem->id; ?>" class="form-control text-center" value="<?= $cartItem->quantity; ?>" data-product-id="<?= $cartItem->product_id; ?>" data-cart-item-id="<?= $cartItem->id; ?>">
                                                                        <span class="input-group-btn">
                                                                            <button type="button" class="btn btn-default btn-spinner-plus" data-cart-item-id="<?= $cartItem->id; ?>" data-dir="up" style="border-radius:0 6px 6px 0;">+</button>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            <?php endif;
                                                        endif; ?>
                                                    </div>

                                                    <?php if ((int)$cartItem->product_id !== (int)($planDefaultProductId ?? 0)): ?>
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-outline-danger"
                                                       style="border-radius:6px; padding:7px 12px; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:4px; white-space:nowrap;"
                                                       onclick="removeFromCart('<?= $cartItem->id; ?>');" title="<?= trans("remove"); ?>">
                                                        <i class="icon-close"></i><span>&nbsp;<?= trans("remove"); ?></span>
                                                    </a>
                                                    <?php endif; ?>

                                                    <?php if (!empty($cartItem->is_bundle)): ?>
                                                        <a href="<?= esc($cartItem->product_url); ?>?cart_item_id=<?= $cartItem->id; ?>&bundle_cat=all&return=<?= esc(base_url($planKey . '-cart')); ?>#tab_bundle_contents"
                                                           class="btn btn-sm btn-outline-primary"
                                                           style="border-radius:6px; padding:7px 12px; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:4px; white-space:nowrap;"
                                                           title="Customize all categories">
                                                            <i class="fa fa-sliders"></i><span>Customize</span>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="javascript:void(0)"
                                                           class="btn btn-sm btn-outline-danger"
                                                           style="border-radius:6px; padding:7px 12px; font-size:13px; font-weight:600; display:inline-flex; align-items:center; gap:4px; white-space:nowrap;"
                                                           onclick="removeFromCart('<?= $cartItem->id; ?>');"
                                                           title="<?= trans("remove"); ?>">
                                                            <i class="fa fa-trash-o"></i><span><?= trans("remove"); ?></span>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- Bundle breakdown -->
                                            <?php if (!empty($cartItem->is_bundle) && (!empty($cartItem->bundle_categories) || !empty($cartItem->bundle_products))): ?>
                                                <div class="bundle-items-container m-t-15 p-3" style="width:100%; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                                                    <div class="d-flex justify-content-between align-items-center m-b-12 pb-2" style="border-bottom:1px solid #e2e8f0; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:6px 12px;">
                                                        <strong style="color:#1e293b; font-size:14px; font-weight:700;">
                                                            <i class="fa fa-cubes text-primary m-r-1"></i> <?= esc($cartItem->product_title); ?> Contents (<?= count(array_filter($cartItem->bundle_products ?? [], function($p) { return (int)($p->quantity ?? 0) > 0; })); ?>)
                                                        </strong>
                                                        <div class="d-flex align-items-center" style="gap:6px; white-space:nowrap; flex-shrink:0;">
                                                            <span style="font-size:12.5px; color:#64748b; font-weight:600;">Total:</span>
                                                            <strong style="font-size:14.5px; color:#2563eb; font-weight:800;">
                                                                <?= priceDecimal($cartItem->total_price, $cart->currency_code); ?>
                                                            </strong>
                                                        </div>
                                                    </div>

                                                    <?php if (!empty($cartItem->bundle_categories)): 
                                                        $displayBundleCats = $cartItem->bundle_categories;
                                                        uasort($displayBundleCats, function($a, $b) {
                                                            return strcasecmp($a['name'] ?? '', $b['name'] ?? '');
                                                        });
                                                    ?>
                                                        <?php foreach ($displayBundleCats as $bIdx => $bCategory): 
                                                            $catItems = array_values(array_filter($bCategory['items'] ?? [], function($a) {
                                                                return (int)($a->quantity ?? 0) > 0;
                                                            }));
                                                            if (empty($catItems)) {
                                                                continue;
                                                            }
                                                            usort($catItems, function($a, $b) {
                                                                return strcasecmp($a->title ?? '', $b->title ?? '');
                                                            });
                                                            $planCartCatId = 'plan_cart_cat_' . $cartItem->id . '_' . ($bCategory['id'] ?? $bIdx);
                                                            $bCatKey = !empty($bCategory['name']) ? ('cat_' . preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower(trim($bCategory['name'])))) : (!empty($bCategory['id']) ? ('cat_' . (int)$bCategory['id']) : 'all');
                                                        ?>
                                                            <div class="bundle-category-section m-b-12" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden; box-shadow:0 1px 2px rgba(0,0,0,0.03);">
                                                                <div class="d-flex justify-content-between align-items-center px-3 py-2 cart-cat-header-toggle" onclick="togglePlanCartCategory('<?= $planCartCatId; ?>', this);" style="background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; cursor:pointer; user-select:none; transition: background-color 0.15s ease;" title="Click to collapse / expand this category">
                                                                    <div style="font-weight:700; font-size:13.5px; color:#1e293b; display:inline-flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                                                        <i class="fa fa-chevron-down cart-cat-chevron text-muted collapsed" style="font-size:11px; transition: transform 0.2s ease;"></i>
                                                                        <span><i class="fa fa-folder-open" style="color:#4f46e5;"></i> <?= esc($bCategory['name']); ?></span>
                                                                        <strong class="cart-cat-price-parenthesis" style="color:#1d4ed8; font-weight:800; font-size:13.5px;">(<?= priceDecimal($bCategory['subtotal'], $cart->currency_code); ?>)</strong>
                                                                        <span class="badge badge-secondary" style="font-size:11px; background:#e2e8f0; color:#475569; font-weight:600; padding:3px 8px; border-radius:12px;"><?= count($catItems); ?> items / <?= $bCategory['total_units']; ?> units</span>
                                                                    </div>
                                                                    <div>
                                                                        <a href="<?= esc($cartItem->product_url); ?>?cart_item_id=<?= $cartItem->id; ?>&return=<?= esc(base_url($planKey . '-cart')); ?>&bundle_cat=<?= esc($bCatKey); ?>#tab_bundle_contents" class="btn btn-sm btn-outline-primary" style="font-size: 12px; padding: 3px 10px; border-radius: 4px; font-weight: 600;" onclick="event.stopPropagation();" title="Customize <?= esc($bCategory['name']); ?>">
                                                                            <i class="fa fa-sliders m-r-1"></i> Customize
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div id="<?= $planCartCatId; ?>" class="table-responsive cart-category-table-wrap" style="display: none;">
                                                                    <table class="table table-sm table-borderless m-b-0" style="font-size:13px; width:100%; margin-bottom:0;">
                                                                        <thead>
                                                                            <tr style="color:#64748b; border-bottom:1px dashed #e2e8f0; font-size:12px; background:#fafafa;">
                                                                                <th style="font-weight:600; padding:8px 6px; width:50px;" class="text-center">Select</th>
                                                                                <th style="font-weight:600; padding:8px 12px;">Item</th>
                                                                                <th class="text-center" style="font-weight:600; padding:8px 12px; width:130px;">Unit Price</th>
                                                                                <th class="text-center" style="font-weight:600; padding:8px 12px; width:70px;">Qty</th>
                                                                                <th class="text-right" style="font-weight:600; padding:8px 12px; width:130px;">Total</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php foreach ($catItems as $bProd): 
                                                                                if ((int)($bProd->quantity ?? 0) <= 0) {
                                                                                    continue;
                                                                                }
                                                                                $isOpt = !empty($bProd->is_optional);
                                                                            ?>
                                                                                <tr style="border-bottom:1px solid #f8fafc;" class="<?= ((int)$bProd->quantity <= 0) ? 'bundle-row-disabled' : ''; ?>" data-cart-item-id="<?= $cartItem->id; ?>" data-product-id="<?= $bProd->product_id; ?>">
                                                                                    <td class="text-center" style="padding:8px 6px; vertical-align:middle;">
                                                                                        <?php if (!$isOpt): ?>
                                                                                            <input type="checkbox" class="cart-item-select-chk" checked disabled title="Mandatory item (included by default)">
                                                                                        <?php else: ?>
                                                                                            <input type="checkbox" class="cart-item-select-chk bundle-cart-opt-chk" data-cart-item-id="<?= $cartItem->id; ?>" data-product-id="<?= $bProd->product_id; ?>" data-min-qty="1" <?= ((int)$bProd->quantity > 0) ? 'checked' : ''; ?> onchange="onCartBundleItemToggle(this);" style="cursor:pointer; width:16px; height:16px;" title="Check to include, uncheck to exclude optional item">
                                                                                        <?php endif; ?>
                                                                                    </td>
                                                                                    <td style="padding:8px 12px; vertical-align:middle;">
                                                                                        <div style="display:flex; align-items:center;">
                                                                                            <img src="<?= getProductMainImage($bProd->product_id, 'image_small'); ?>" alt="<?= esc($bProd->title); ?>" style="width:36px; height:36px; object-fit:cover; border-radius:4px; margin-right:10px; border:1px solid #e2e8f0; flex-shrink:0;">
                                                                                            <div>
                                                                                                <a href="<?= esc($bProd->product_url); ?>" style="color:#1e293b; font-weight:500; text-decoration:none;"><?= esc($bProd->title); ?></a>
                                                                                                <?php if (!empty($bProd->sku)): ?><br><small class="text-muted" style="font-size:11px;">SKU: <?= esc($bProd->sku); ?></small><?php endif; ?>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-center" style="padding:8px 12px; vertical-align:middle; color:#475569;">
                                                                                        <?php if (!empty($bProd->has_discount)): ?><del style="font-size:11px; color:#94a3b8; margin-right:3px;"><?= priceDecimal($bProd->original_price, $cart->currency_code); ?></del><?php endif; ?>
                                                                                        <span style="font-weight:600; color:#334155;"><?= priceDecimal($bProd->unit_price, $cart->currency_code); ?></span>
                                                                                    </td>
                                                                                    <td class="text-center" style="padding:8px 12px; vertical-align:middle; font-weight:600; color:#1e293b;">
                                                                                        <div style="display:inline-flex; align-items:center; justify-content:center; gap:4px;">
                                                                                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="changeCartBundleQty(this, -1);" style="padding:1px 6px; font-size:11px; font-weight:700; line-height:1.2; border-radius:3px;">-</button>
                                                                                            <span class="bundle-cart-qty-val" style="min-width:22px; display:inline-block; font-weight:700; text-align:center;"><?= $bProd->quantity; ?></span>
                                                                                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="changeCartBundleQty(this, 1);" style="padding:1px 6px; font-size:11px; font-weight:700; line-height:1.2; border-radius:3px;">+</button>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-right font-weight-bold" style="padding:8px 12px; vertical-align:middle; color:#2563eb;">
                                                                                        <?php if (!empty($bProd->has_discount)): ?><del style="font-size:11px; color:#94a3b8; font-weight:400; margin-right:3px;"><?= priceDecimal($bProd->original_total_price, $cart->currency_code); ?></del><?php endif; ?>
                                                                                        <span class="bundle-line-total-disp"><?= priceDecimal($bProd->total_price, $cart->currency_code); ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php endforeach; ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>

                                                    <?php else: 
                                                        $flatBundleProds = array_values(array_filter($cartItem->bundle_products ?? [], function($p) {
                                                            return (int)($p->quantity ?? 0) > 0;
                                                        }));
                                                        if (!empty($flatBundleProds)):
                                                    ?>
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-borderless m-b-0" style="font-size:13px; width:100%;">
                                                                <thead>
                                                                    <tr style="color:#718096; border-bottom:1px dashed #cbd5e0; font-size:12px;">
                                                                        <th style="font-weight:600; padding:6px 6px; width:50px;" class="text-center">Select</th>
                                                                        <th style="font-weight:600; padding:6px 10px;">Item</th>
                                                                        <th class="text-center" style="font-weight:600; padding:6px 10px; width:130px;">Unit Price</th>
                                                                        <th class="text-center" style="font-weight:600; padding:6px 10px; width:70px;">Qty</th>
                                                                        <th class="text-right" style="font-weight:600; padding:6px 10px; width:130px;">Subtotal</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($flatBundleProds as $bProd): 
                                                                        if ((int)($bProd->quantity ?? 0) <= 0) {
                                                                            continue;
                                                                        }
                                                                        $isOpt = !empty($bProd->is_optional);
                                                                    ?>
                                                                        <tr style="border-bottom:1px solid #edf2f7;" class="<?= ((int)$bProd->quantity <= 0) ? 'bundle-row-disabled' : ''; ?>" data-cart-item-id="<?= $cartItem->id; ?>" data-product-id="<?= $bProd->product_id; ?>">
                                                                            <td class="text-center" style="padding:8px 6px; vertical-align:middle;">
                                                                                <?php if (!$isOpt): ?>
                                                                                    <input type="checkbox" class="cart-item-select-chk" checked disabled title="Mandatory item (included by default)">
                                                                                <?php else: ?>
                                                                                    <input type="checkbox" class="cart-item-select-chk bundle-cart-opt-chk" data-cart-item-id="<?= $cartItem->id; ?>" data-product-id="<?= $bProd->product_id; ?>" data-min-qty="1" <?= ((int)$bProd->quantity > 0) ? 'checked' : ''; ?> onchange="onCartBundleItemToggle(this);" style="cursor:pointer; width:16px; height:16px;" title="Check to include, uncheck to exclude optional item">
                                                                                <?php endif; ?>
                                                                            </td>
                                                                            <td style="padding:8px 10px; vertical-align:middle;">
                                                                                <div style="display:flex; align-items:center;">
                                                                                    <img src="<?= getProductMainImage($bProd->product_id, 'image_small'); ?>" alt="<?= esc($bProd->title); ?>" style="width:36px; height:36px; object-fit:cover; border-radius:4px; margin-right:10px; border:1px solid #e2e8f0; flex-shrink:0;">
                                                                                    <div>
                                                                                        <a href="<?= esc($bProd->product_url); ?>" style="color:#2d3748; font-weight:500; text-decoration:none;"><?= esc($bProd->title); ?></a>
                                                                                        <?php if (!empty($bProd->sku)): ?><br><small class="text-muted" style="font-size:11px;">SKU: <?= esc($bProd->sku); ?></small><?php endif; ?>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center" style="padding:8px 10px; vertical-align:middle; color:#4a5568;">
                                                                                <?php if (!empty($bProd->has_discount)): ?><del style="font-size:11px; color:#94a3b8; margin-right:3px;"><?= priceDecimal($bProd->original_price, $cart->currency_code); ?></del><?php endif; ?>
                                                                                <span style="font-weight:600;"><?= priceDecimal($bProd->unit_price, $cart->currency_code); ?></span>
                                                                            </td>
                                                                            <td class="text-center" style="padding:8px 10px; vertical-align:middle; font-weight:600; color:#2d3748;">
                                                                                <div style="display:inline-flex; align-items:center; justify-content:center; gap:4px;">
                                                                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="changeCartBundleQty(this, -1);" style="padding:1px 6px; font-size:11px; font-weight:700; line-height:1.2; border-radius:3px;">-</button>
                                                                                    <span class="bundle-cart-qty-val" style="min-width:22px; display:inline-block; font-weight:700; text-align:center;"><?= $bProd->quantity; ?></span>
                                                                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="changeCartBundleQty(this, 1);" style="padding:1px 6px; font-size:11px; font-weight:700; line-height:1.2; border-radius:3px;">+</button>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-right font-weight-bold" style="padding:8px 10px; vertical-align:middle; color:#2b6cb0;">
                                                                                <?php if (!empty($bProd->has_discount)): ?><del style="font-size:11px; color:#94a3b8; font-weight:400; margin-right:3px;"><?= priceDecimal($bProd->original_total_price, $cart->currency_code); ?></del><?php endif; ?>
                                                                                <span class="bundle-line-total-disp"><?= priceDecimal($bProd->total_price, $cart->currency_code); ?></span>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>

                                            <?php elseif (!empty($cartItem->is_bundle) && !empty($cartItem->bundle_summary)): ?>
                                                <div class="bundle-breakdown m-t-10 m-b-10">
                                                    <div class="d-flex justify-content-between align-items-center m-b-5">
                                                        <strong style="font-size:12px; color:#4a5568;"><i class="fa fa-cubes text-primary"></i> <?= esc($cartItem->product_title); ?> Items:</strong>
                                                        <a href="<?= esc($cartItem->product_url); ?>?cart_item_id=<?= $cartItem->id; ?>&bundle_cat=all#tab_bundle_contents" class="btn btn-xs btn-outline-primary" style="font-size:11px; padding:2px 8px;">Customize</a>
                                                    </div>
                                                    <?php foreach ($cartItem->bundle_summary as $b): ?>
                                                        <small class="text-muted"><i class="icon-arrow-right"></i> <?= esc($b) ?></small><br>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    <?php endforeach;
                                    endif; ?>

                                </div>
                                <?php /* Keep Shopping button hidden on plan cart pages */ ?>
                            </div>

                            <!-- ── Right column: order summary ── -->
                            <div class="col-sm-12 col-lg-4">
                                <div class="right" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">

                                    <!-- Plan label in sidebar -->
                                    <div style="background:<?= $c['badge_bg'] ?>; border:1px solid <?= $c['border'] ?>; border-radius:8px; padding:10px 14px; margin-bottom:18px; text-align:center;">
                                        <span style="font-size:13px; font-weight:700; color:<?= $c['badge_text'] ?>;">
                                            <i class="fa <?= $ic ?>"></i>&nbsp; <?= esc($planLabel) ?> Plan — Order Summary
                                        </span>
                                    </div>

                                    <!-- Subtotal -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; font-size:14px; color:#334155;">
                                        <span style="font-weight:600;"><?= trans("subtotal"); ?></span>
                                        <strong style="font-size:15px; color:#1e293b; text-align:right; min-width:100px;"><?= priceDecimal($cart->totals->subtotal, $cart->currency_code); ?></strong>
                                    </div>

                                    <!-- Referral / Affiliate Discount -->
                                    <?php if ($cart->totals->affiliate_discount > 0): ?>
                                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:13.5px; color:#15803d;">
                                            <span><?= trans("referral_discount"); ?> (<?= (int)round((float)$cart->totals->affiliate_discount_rate); ?>%)</span>
                                            <strong style="text-align:right; min-width:100px;">- <?= priceDecimal($cart->totals->affiliate_discount, $cart->currency_code); ?></strong>
                                        </div>
                                    <?php endif; ?>

                                    <!-- GST Breakdown Section -->
                                    <?php if (!empty($cart->totals->vat) && $cart->totals->vat > 0):
                                        $cartSellerId = !empty($cart->items[0]->seller_id) ? $cart->items[0]->seller_id : null;
                                        $gstRate = !empty($cart->items[0]->product_vat_rate) ? $cart->items[0]->product_vat_rate : 18;
                                        $cartGst = calculateGstDetails($gstRate, $cart->totals->vat, $cartSellerId, $cart->location_state_id ?? null);
                                    ?>
                                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px; font-size:14px; color:#334155;">
                                            <span style="font-weight:600;">
                                                <?= trans("total_gst"); ?> <span style="font-size:12px; font-weight:normal; color:#64748b;">(<?= $cartGst['is_interstate'] ? (int)round((float)$cartGst['igst_rate']) . '%' : (int)round((float)$cartGst['cgst_rate'] + (float)$cartGst['sgst_rate']) . '%'; ?>)</span>
                                            </span>
                                            <strong style="font-size:14.5px; color:#1e293b; text-align:right; min-width:100px;"><?= priceDecimal($cart->totals->vat, $cart->currency_code); ?></strong>
                                        </div>
                                        <?php if ($cartGst['is_interstate']): ?>
                                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12.5px; color:#64748b; padding-left:12px;">
                                                <span>&bull; <?= trans("igst"); ?> (<?= (int)round((float)$cartGst['igst_rate']); ?>%)</span>
                                                <span style="text-align:right; min-width:100px;"><?= priceDecimal($cartGst['igst_amount'], $cart->currency_code); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; font-size:12.5px; color:#64748b; padding-left:12px;">
                                                <span>&bull; <?= trans("cgst"); ?> (<?= (int)round((float)$cartGst['cgst_rate']); ?>%)</span>
                                                <span style="text-align:right; min-width:100px;"><?= priceDecimal($cartGst['cgst_amount'], $cart->currency_code); ?></span>
                                            </div>
                                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12.5px; color:#64748b; padding-left:12px;">
                                                <span>&bull; <?= trans("sgst"); ?> (<?= (int)round((float)$cartGst['sgst_rate']); ?>%)</span>
                                                <span style="text-align:right; min-width:100px;"><?= priceDecimal($cartGst['sgst_amount'], $cart->currency_code); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <!-- Coupon Code Discount -->
                                    <?php if (!empty($cart->coupon_code)): ?>
                                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:13.5px; color:#15803d;">
                                            <span><?= trans("coupon"); ?> [<?= esc($cart->coupon_code); ?>] <a href="javascript:void(0)" class="font-weight-normal text-danger" onclick="removeCartDiscountCoupon();">[<?= trans("remove"); ?>]</a></span>
                                            <strong style="text-align:right; min-width:100px;">- <?= priceDecimal($cart->totals->coupon_discount, $cart->currency_code); ?></strong>
                                        </div>
                                    <?php endif; ?>

                                    <hr style="margin:14px 0 12px 0; border:0; border-top:1.5px solid #e2e8f0;">

                                    <!-- Grand Total Row -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:16px;">
                                        <strong style="font-size:16px; color:#0f172a; font-weight:700;"><?= trans("total"); ?></strong>
                                        <strong style="font-size:20px; font-weight:800; color:#1d4ed8; text-align:right; min-width:100px;"><?= priceDecimal($cart->totals->total_before_shipping, $cart->currency_code); ?></strong>
                                    </div>
                                    <div style="text-align:right; font-size:11px; color:#94a3b8; margin-top:2px;">
                                        (Inclusive of all taxes & charges)
                                    </div>

                                    <!-- Savings Banner at Bottom -->
                                    <?php if (!empty($cart->totals->total_savings) && $cart->totals->total_savings > 0): ?>
                                        <div style="margin-top:16px; background:#f0fdf4; border:1px dashed #86efac; border-radius:8px; padding:10px 14px;">
                                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                                <strong style="color:#166534; font-size:13px;"><i class="fa fa-tag text-success m-r-1"></i> Total Savings</strong>
                                                <strong class="text-success" style="font-size:14px; font-weight:800; color:#15803d !important; text-align:right;">- <?= priceDecimal($cart->totals->total_savings, $cart->currency_code); ?></strong>
                                            </div>
                                            <?php if (!empty($cart->totals->savings_percentage) && $cart->totals->savings_percentage > 0): ?>
                                                <div style="font-size:11px; color:#16a34a; font-weight:600; margin-top:4px;">🎉 You are saving <?= (int)round((float)$cart->totals->savings_percentage); ?>% on this order!</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php
                                    // Current user info (if authenticated)
                                    $shopUser = authCheck() ? user() : null;
                                    $shopUserEmail = !empty($shopUser) ? (string)$shopUser->email : '';
                                    $shopUserName = !empty($shopUser) ? (string)(trim(($shopUser->first_name ?? '') . ' ' . ($shopUser->last_name ?? '')) ?: $shopUser->username) : '';

                                    // Build quotation data for proposal request
                                    $proposalItems = [];
                                    $proposalPackages = [];
                                    if (!empty($cart->items)) {
                                        foreach ($cart->items as $ci) {
                                            if ((int)($ci->quantity ?? 0) <= 0) continue;
                                            $pkgTitle = (string)(!empty($ci->product_title) ? $ci->product_title : (!empty($ci->title) ? $ci->title : 'Package'));
                                            $origPrice = (float)($ci->original_unit_price ?? ($ci->original_price ?? $ci->unit_price ?? 0));
                                            $unitPrice = (float)($ci->unit_price ?? 0);
                                            $pkgQty    = (int)$ci->quantity;
                                            $discAmt   = (float)($ci->discount_amount ?? max(0, ($origPrice - $unitPrice) * $pkgQty));
                                            $proposalPackages[] = [
                                                'product_id'     => (int)($ci->product_id ?? 0),
                                                'title'          => $pkgTitle,
                                                'quantity'       => $pkgQty,
                                                'unit_price'     => round($unitPrice),
                                                'total_price'    => round((float)($ci->total_price ?? ($unitPrice * $pkgQty))),
                                                'original_price' => round($origPrice),
                                                'discount_amount'=> round($discAmt)
                                            ];

                                            $hasBundle = !empty($ci->is_bundle) && (!empty($ci->bundle_categories) || !empty($ci->bundle_products));
                                            if ($hasBundle && !empty($ci->bundle_categories)) {
                                                foreach ($ci->bundle_categories as $bCat) {
                                                    $catName = $bCat['name'] ?? 'General';
                                                    foreach (($bCat['items'] ?? []) as $bp) {
                                                        $q = (int)($bp->quantity ?? 0);
                                                        if ($q <= 0) continue;
                                                        $up = (float)($bp->unit_price ?? 0);
                                                        $proposalItems[] = [
                                                            'package'    => $pkgTitle,
                                                            'category'   => $catName,
                                                            'item'       => (string)($bp->title ?? ''),
                                                            'qty'        => $q,
                                                            'unit_price' => $up,
                                                            'total'      => $q * $up
                                                        ];
                                                    }
                                                }
                                            } else {
                                                $q = (int)$ci->quantity;
                                                $up = (float)($ci->unit_price ?? 0);
                                                $proposalItems[] = [
                                                    'package'    => $pkgTitle,
                                                    'category'   => 'Lab',
                                                    'item'       => $pkgTitle,
                                                    'qty'        => $q,
                                                    'unit_price' => $up,
                                                    'total'      => $q * $up
                                                ];
                                            }
                                        }
                                    }

                                    $rawItemTotal = array_sum(array_column($proposalItems, 'total'));
                                    $cartSubtotal = (float)($cart->totals->subtotal ?? $rawItemTotal);
                                    $cartSavings  = (float)($cart->totals->total_savings ?? 0);
                                    $cartVat      = (float)($cart->totals->vat ?? 0);
                                    $cartGrand    = (float)($cart->totals->total_before_shipping ?? ($cartSubtotal + $cartVat));
                                    $gstRateVal   = !empty($cartGst['is_interstate'])
                                        ? (float)($cartGst['igst_rate'] ?? 10.0)
                                        : (!empty($cartGst['cgst_rate']) ? (float)($cartGst['cgst_rate'] + $cartGst['sgst_rate']) : 10.0);

                                    $proposalPayload = json_encode([
                                        'items'        => $proposalItems,
                                        'packages'     => $proposalPackages,
                                        'raw_total'    => round($rawItemTotal),
                                        'subtotal'     => round($cartSubtotal),
                                        'discount'     => round($cartSavings),
                                        'tax_amount'   => round($cartVat),
                                        'tax_percent'  => $gstRateVal,
                                        'grand_total'  => round($cartGrand)
                                    ]);
                                    $skillvationBase = rtrim(env('LARAVEL_APP_URL', str_replace('/club-shop', '', rtrim(base_url(), '/'))), '/');
                                    $allowLabPurchase = true;
                                    $allowLabProposal = true;
                                    try {
                                        $laravelDb = \Config\Database::connect('laravel');
                                        $prefix = ($planFamily === 'composite') ? 'composite_lab' : 'skillvation_lab';
                                        $toggles = $laravelDb->table('settings')
                                            ->select('key, value')
                                            ->whereIn('key', [$prefix . '_purchase_status', $prefix . '_proposal_status'])
                                            ->get()
                                            ->getResult();
                                        foreach ($toggles as $tg) {
                                            if ($tg->key === $prefix . '_purchase_status') {
                                                $allowLabPurchase = ($tg->value !== 'inactive');
                                            } elseif ($tg->key === $prefix . '_proposal_status') {
                                                $allowLabProposal = ($tg->value !== 'inactive');
                                            }
                                        }
                                    } catch (\Throwable $e) {
                                        // Default to enabled if Laravel DB is unreachable
                                    }
                                    ?>

                                    <?php if ($allowLabPurchase): ?>
                                    <!-- 1. Primary Action: Continue to Checkout -->
                                    <div class="row-custom m-t-24 m-b-10">
                                        <?php if (empty($cart->is_valid)): ?>
                                            <a href="javascript:void(0)" class="btn btn-block btn-custom"><?= trans("continue_to_checkout"); ?></a>
                                        <?php else:
                                            $showCheckoutBtn = false;
                                            if (authCheck()) {
                                                $showCheckoutBtn = true;
                                            } elseif ($generalSettings->guest_checkout == 1 && !$cart->has_digital_product) {
                                                $showCheckoutBtn = true;
                                            }
                                            if ($showCheckoutBtn):
                                                if ($cart->has_physical_product == true && $productSettings->marketplace_shipping == 1): ?>
                                                    <a href="<?= generateUrl('cart', 'shipping'); ?>" class="btn btn-block btn-custom" style="padding:12px; font-size:15px; font-weight:700;"><?= trans("continue_to_checkout"); ?> <i class="fa fa-arrow-right m-l-5"></i></a>
                                                <?php else: ?>
                                                    <a href="<?= generateUrl('cart', 'payment_method'); ?>" class="btn btn-block btn-custom" style="padding:12px; font-size:15px; font-weight:700;"><?= trans("continue_to_checkout"); ?> <i class="fa fa-arrow-right m-l-5"></i></a>
                                                <?php endif;
                                            else: ?>
                                                <a href="#" class="btn btn-block btn-custom" data-toggle="modal" data-target="#loginModal" style="padding:12px; font-size:15px; font-weight:700;"><?= trans("continue_to_checkout"); ?> <i class="fa fa-arrow-right m-l-5"></i></a>
                                            <?php endif;
                                        endif; ?>
                                    </div>
                                    <?php endif; ?>

                                    
                                    <?php if ($allowLabProposal): ?>
                                    <!-- 2. Secondary Action: Request Detailed Proposal to Email -->
                                    <div class="row-custom m-t-5 m-b-15">
                                        <style>
                                            #sendProposalBtn {
                                                background-color: #f0f9ff !important;
                                                color: #0284c7 !important;
                                                border: 2px solid #0284c7 !important;
                                                font-weight: 700 !important;
                                                font-size: 15px !important;
                                                border-radius: 8px !important;
                                                padding: 12px 14px !important;
                                                box-shadow: 0 1px 3px rgba(2, 132, 199, 0.12) !important;
                                                transition: all 0.2s ease-in-out !important;
                                                display: flex !important;
                                                align-items: center !important;
                                                justify-content: center !important;
                                                gap: 8px !important;
                                                width: 100% !important;
                                                cursor: pointer !important;
                                                text-decoration: none !important;
                                            }
                                            #sendProposalBtn,
                                            #sendProposalBtn *,
                                            #sendProposalBtn i,
                                            #sendProposalBtn span {
                                                color: #0284c7 !important;
                                            }
                                            #sendProposalBtn:hover,
                                            #sendProposalBtn:focus,
                                            #sendProposalBtn:active {
                                                background-color: #0284c7 !important;
                                                border-color: #0284c7 !important;
                                                color: #ffffff !important;
                                                box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25) !important;
                                            }
                                            #sendProposalBtn:hover *,
                                            #sendProposalBtn:focus *,
                                            #sendProposalBtn:active *,
                                            #sendProposalBtn:hover i,
                                            #sendProposalBtn:focus i,
                                            #sendProposalBtn:active i,
                                            #sendProposalBtn:hover span,
                                            #sendProposalBtn:focus span,
                                            #sendProposalBtn:active span {
                                                color: #ffffff !important;
                                            }
                                        </style>
                                        <?php if (!authCheck()): ?>
                                            <div style="margin-bottom:8px;">
                                                <input type="email" id="proposalGuestEmail" class="form-control form-input" placeholder="Enter email for proposal quotation" style="font-size:13px; height:38px; border-radius:6px;">
                                            </div>
                                        <?php endif; ?>
                                        <button type="button" id="sendProposalBtn" class="btn btn-block"
                                            onclick="sendCartProposal(this)">
                                            <i class="fa-solid fa-file-lines" style="color: #0284c7 !important; font-size: 15px !important; margin-right: 6px;"></i>
                                            <span style="color: #0284c7 !important; font-weight: 700 !important; font-size: 15px !important;">Request Detailed Proposal</span>
                                        </button>
                                        <div id="sendProposalMsg" style="margin-top:10px; font-size:13px; display:none; text-align:center;"></div>
                                    </div>

                                    <script>
                                    (function(){
                                        window.__cartProposal = {
                                            url: '<?= $skillvationBase ?>/cart-proposal',
                                            planKey: '<?= esc($planKey) ?>',
                                            userEmail: '<?= esc($shopUserEmail) ?>',
                                            userName: '<?= esc($shopUserName) ?>',
                                            items: <?= $proposalPayload ?: '[]' ?>
                                        };
                                    })();
                                    function sendCartProposal(btn){
                                        var cfg = window.__cartProposal || {};
                                        var msg = document.getElementById('sendProposalMsg');
                                        var guestInput = document.getElementById('proposalGuestEmail');
                                        var targetEmail = (cfg.userEmail || (guestInput ? guestInput.value.trim() : '')).trim();

                                        if (!targetEmail) {
                                            if (msg) {
                                                msg.style.display = 'block';
                                                msg.style.color = '#b91c1c';
                                                msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> Please enter an email address to receive the proposal.';
                                            }
                                            if (guestInput) { guestInput.focus(); }
                                            return;
                                        }

                                        var defaultContent = '<i class="fa-solid fa-file-lines" style="color: inherit !important; font-size: 15px !important; margin-right: 6px;"></i> <span style="color: inherit !important; font-weight: 700 !important; font-size: 15px !important;">Request Detailed Proposal</span>';
                                        btn.disabled = true;
                                        btn.innerHTML = '<i class="fa fa-spinner fa-spin" style="margin-right: 6px;"></i> <span>Sending Proposal…</span>';
                                        var fd = new FormData();
                                        fd.append('plan_key', cfg.planKey || '');
                                        fd.append('user_email', targetEmail);
                                        if (cfg.userName) {
                                            fd.append('user_name', cfg.userName);
                                        }
                                        var pData = cfg.items || {};
                                        fd.append('items', JSON.stringify(pData.items || []));
                                        fd.append('packages', JSON.stringify(pData.packages || []));
                                        if (pData.subtotal !== undefined) fd.append('subtotal', pData.subtotal);
                                        if (pData.discount !== undefined) {
                                            fd.append('discount', pData.discount);
                                            fd.append('discount_amount', pData.discount);
                                        }
                                        if (pData.tax_amount !== undefined) fd.append('tax_amount', pData.tax_amount);
                                        if (pData.tax_percent !== undefined) fd.append('tax_percent', pData.tax_percent);
                                        if (pData.grand_total !== undefined) fd.append('grand_total', pData.grand_total);
                                        if (pData.raw_total !== undefined) fd.append('raw_total', pData.raw_total);

                                        fetch(cfg.url, {
                                            method: 'POST',
                                            headers: { 'Accept': 'application/json' },
                                            credentials: 'include',
                                            body: fd
                                        })
                                        .then(function(r){ return r.json().then(function(j){ return {ok: r.ok, body: j}; }); })
                                        .then(function(res){
                                            if (msg) { msg.style.display = 'block'; }
                                            if (res.ok && res.body && res.body.status === 'success') {
                                                if (msg) {
                                                    msg.style.color = '#15803d';
                                                    msg.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + (res.body.message || 'Proposal sent to your email.');
                                                }
                                                btn.innerHTML = '<i class="fa fa-check" style="margin-right: 6px;"></i> <span>Proposal Sent</span>';
                                                btn.style.setProperty('background-color', '#15803d', 'important');
                                                btn.style.setProperty('border-color', '#15803d', 'important');
                                                btn.style.setProperty('color', '#ffffff', 'important');
                                            } else {
                                                if (msg) {
                                                    msg.style.color = '#b91c1c';
                                                    msg.innerHTML = (res.body && res.body.message) ? res.body.message : 'Could not send the proposal. Please check your email and try again.';
                                                }
                                                btn.disabled = false;
                                                btn.innerHTML = defaultContent;
                                            }
                                        })
                                        .catch(function(){
                                            if (msg) { msg.style.display = 'block'; msg.style.color = '#b91c1c'; msg.innerHTML = 'Network error. Please try again.'; }
                                            btn.disabled = false;
                                            btn.innerHTML = defaultContent;
                                        });
                                    }
                                    </script>
                                    <?php endif; ?>

                                    <div class="clearfix"></div>

                                    <hr class="m-t-20 m-b-20">

                                    <form action="<?= base_url('cart/coupon-code-post'); ?>" method="post" id="form_validate" class="m-0">
                                        <?= csrf_field(); ?>
                                        <label class="font-600"><?= trans("discount_coupon") ?></label>
                                        <div class="cart-discount-coupon">
                                            <input type="text" name="coupon_code" class="form-control form-input" value="<?= esc(old('coupon_code')); ?>" maxlength="254" placeholder="<?= trans("coupon_code") ?>" required>
                                            <button type="submit" class="btn btn-custom m-l-5"><?= trans("apply") ?></button>
                                        </div>
                                    </form>
                                    <div class="cart-coupon-error">
                                        <?php if (!empty(helperGetSession('error_coupon_code'))): ?>
                                            <div class="text-danger"><?= helperGetSession('error_coupon_code'); ?></div>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="shopping-cart-empty">
                        <p><strong class="font-600"><?= trans("your_cart_is_empty"); ?></strong></p>
                        <a href="<?= langBaseUrl(); ?>" class="btn btn-lg btn-custom"><i class="icon-arrow-left"></i>&nbsp;<?= trans("shop_now"); ?></a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script>
function togglePlanCartCategory(catId, toggleEl) {
    var $content = $('#' + catId);
    var $chevron = $(toggleEl).find('.cart-cat-chevron');
    if ($content.length) {
        $content.slideToggle(200, function() {
            if ($content.is(':visible')) {
                $chevron.removeClass('collapsed');
            } else {
                $chevron.addClass('collapsed');
            }
        });
    }
}

function onCartBundleItemToggle(chk) {
    var $chk = $(chk);
    var cartItemId = $chk.data('cart-item-id');
    var productId = $chk.data('product-id');
    var minQty = parseInt($chk.data('min-qty')) || 1;
    var newQty = $chk.is(':checked') ? minQty : 0;
    var $row = $chk.closest('tr');
    $row.find('.bundle-cart-qty-val').text(newQty);
    if (newQty === 0) {
        $row.addClass('bundle-row-disabled');
    } else {
        $row.removeClass('bundle-row-disabled');
    }
    syncBundleItemToCart(cartItemId, productId, newQty);
}

function changeCartBundleQty(btn, delta) {
    var $row = $(btn).closest('tr');
    var $chk = $row.find('.bundle-cart-opt-chk');
    var cartItemId = $row.data('cart-item-id') || $chk.data('cart-item-id');
    var productId = $row.data('product-id') || $chk.data('product-id');
    var $qtySpan = $row.find('.bundle-cart-qty-val');
    var currentQty = parseInt($qtySpan.text()) || 0;
    var isOptional = $chk.length > 0;
    var minAllowed = isOptional ? 0 : 1;
    var newQty = Math.max(minAllowed, currentQty + delta);
    if (newQty === currentQty) return;
    $qtySpan.text(newQty);
    if ($chk.length) {
        $chk.prop('checked', newQty > 0);
        if (newQty === 0) {
            $row.addClass('bundle-row-disabled');
        } else {
            $row.removeClass('bundle-row-disabled');
        }
    }
    syncBundleItemToCart(cartItemId, productId, newQty);
}

var cartBundleSyncTimer = null;
function syncBundleItemToCart(cartItemId, productId, qty) {
    if (cartBundleSyncTimer) clearTimeout(cartBundleSyncTimer);
    cartBundleSyncTimer = setTimeout(function() {
        var csrfName = '<?= csrf_token(); ?>';
        var csrfHash = $('input[name="' + csrfName + '"]').val() || '<?= csrf_hash(); ?>';
        $.ajax({
            url: '<?= base_url("cart/update-bundle-item"); ?>',
            type: 'POST',
            data: {
                cart_item_id: cartItemId,
                product_id: productId,
                quantity: qty,
                [csrfName]: csrfHash
            },
            dataType: 'json',
            success: function(res) {
                if (res && res.csrfHash) {
                    $('input[name="' + csrfName + '"]').val(res.csrfHash);
                }
                if (res && res.result) {
                    location.reload();
                }
            }
        });
    }, 300);
}
</script>
