<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$VPhpMsLoginList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentForm, currentPageID;
var fv_php_ms_loginlist;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object
    currentPageID = ew.PAGE_ID = "list";
    fv_php_ms_loginlist = currentForm = new ew.Form("fv_php_ms_loginlist", "list");
    fv_php_ms_loginlist.formKeyCountName = '<?= $Page->FormKeyCountName ?>';
    loadjs.done("fv_php_ms_loginlist");
});
var fv_php_ms_loginlistsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object for search
    fv_php_ms_loginlistsrch = currentSearchForm = new ew.Form("fv_php_ms_loginlistsrch");

    // Dynamic selection lists

    // Filters
    fv_php_ms_loginlistsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fv_php_ms_loginlistsrch");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($Page->TotalRecords > 0 && $Page->ExportOptions->visible()) { ?>
<?php $Page->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->ImportOptions->visible()) { ?>
<?php $Page->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->SearchOptions->visible()) { ?>
<?php $Page->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($Page->FilterOptions->visible()) { ?>
<?php $Page->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$Page->renderOtherOptions();
?>
<?php if ($Security->canSearch()) { ?>
<?php if (!$Page->isExport() && !$Page->CurrentAction) { ?>
<form name="fv_php_ms_loginlistsrch" id="fv_php_ms_loginlistsrch" class="form-inline ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fv_php_ms_loginlistsrch-search-panel" class="<?= $Page->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="v_php_ms_login">
    <div class="ew-extended-search">
<div id="xsr_<?= $Page->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
    <div class="ew-quick-search input-group">
        <input type="text" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>" placeholder="<?= HtmlEncode($Language->phrase("Search")) ?>">
        <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
        <div class="input-group-append">
            <button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?= $Language->phrase("SearchBtn") ?></button>
            <button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span></button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item<?php if ($Page->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?= $Language->phrase("QuickSearchAuto") ?></a>
                <a class="dropdown-item<?php if ($Page->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?= $Language->phrase("QuickSearchExact") ?></a>
                <a class="dropdown-item<?php if ($Page->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?= $Language->phrase("QuickSearchAll") ?></a>
                <a class="dropdown-item<?php if ($Page->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?= $Language->phrase("QuickSearchAny") ?></a>
            </div>
        </div>
    </div>
</div>
    </div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<?php if ($Page->TotalRecords > 0 || $Page->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> v_php_ms_login">
<?php if (!$Page->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$Page->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?= CurrentPageUrl(false) ?>">
<?= $Page->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="fv_php_ms_loginlist" id="fv_php_ms_loginlist" class="form-inline ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="v_php_ms_login">
<div id="gmp_v_php_ms_login" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_v_php_ms_loginlist" class="table ew-table"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Page->RowType = ROWTYPE_HEADER;

// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->lg_nik->Visible) { // lg_nik ?>
        <th data-name="lg_nik" class="<?= $Page->lg_nik->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_nik" class="v_php_ms_login_lg_nik"><?= $Page->renderSort($Page->lg_nik) ?></div></th>
<?php } ?>
<?php if ($Page->lg_name->Visible) { // lg_name ?>
        <th data-name="lg_name" class="<?= $Page->lg_name->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_name" class="v_php_ms_login_lg_name"><?= $Page->renderSort($Page->lg_name) ?></div></th>
<?php } ?>
<?php if ($Page->lg_password->Visible) { // lg_password ?>
        <th data-name="lg_password" class="<?= $Page->lg_password->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_password" class="v_php_ms_login_lg_password"><?= $Page->renderSort($Page->lg_password) ?></div></th>
<?php } ?>
<?php if ($Page->description->Visible) { // description ?>
        <th data-name="description" class="<?= $Page->description->headerCellClass() ?>"><div id="elh_v_php_ms_login_description" class="v_php_ms_login_description"><?= $Page->renderSort($Page->description) ?></div></th>
<?php } ?>
<?php if ($Page->sectionParent->Visible) { // sectionParent ?>
        <th data-name="sectionParent" class="<?= $Page->sectionParent->headerCellClass() ?>"><div id="elh_v_php_ms_login_sectionParent" class="v_php_ms_login_sectionParent"><?= $Page->renderSort($Page->sectionParent) ?></div></th>
<?php } ?>
<?php if ($Page->lg_location->Visible) { // lg_location ?>
        <th data-name="lg_location" class="<?= $Page->lg_location->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_location" class="v_php_ms_login_lg_location"><?= $Page->renderSort($Page->lg_location) ?></div></th>
<?php } ?>
<?php if ($Page->lg_product->Visible) { // lg_product ?>
        <th data-name="lg_product" class="<?= $Page->lg_product->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_product" class="v_php_ms_login_lg_product"><?= $Page->renderSort($Page->lg_product) ?></div></th>
<?php } ?>
<?php if ($Page->lg_email_aio->Visible) { // lg_email_aio ?>
        <th data-name="lg_email_aio" class="<?= $Page->lg_email_aio->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_email_aio" class="v_php_ms_login_lg_email_aio"><?= $Page->renderSort($Page->lg_email_aio) ?></div></th>
<?php } ?>
<?php if ($Page->lg_email_private->Visible) { // lg_email_private ?>
        <th data-name="lg_email_private" class="<?= $Page->lg_email_private->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_email_private" class="v_php_ms_login_lg_email_private"><?= $Page->renderSort($Page->lg_email_private) ?></div></th>
<?php } ?>
<?php if ($Page->phone->Visible) { // phone ?>
        <th data-name="phone" class="<?= $Page->phone->headerCellClass() ?>"><div id="elh_v_php_ms_login_phone" class="v_php_ms_login_phone"><?= $Page->renderSort($Page->phone) ?></div></th>
<?php } ?>
<?php if ($Page->lg_aktif->Visible) { // lg_aktif ?>
        <th data-name="lg_aktif" class="<?= $Page->lg_aktif->headerCellClass() ?>"><div id="elh_v_php_ms_login_lg_aktif" class="v_php_ms_login_lg_aktif"><?= $Page->renderSort($Page->lg_aktif) ?></div></th>
<?php } ?>
<?php if ($Page->n_photo->Visible) { // n_photo ?>
        <th data-name="n_photo" class="<?= $Page->n_photo->headerCellClass() ?>"><div id="elh_v_php_ms_login_n_photo" class="v_php_ms_login_n_photo"><?= $Page->renderSort($Page->n_photo) ?></div></th>
<?php } ?>
<?php if ($Page->user_level->Visible) { // user_level ?>
        <th data-name="user_level" class="<?= $Page->user_level->headerCellClass() ?>"><div id="elh_v_php_ms_login_user_level" class="v_php_ms_login_user_level"><?= $Page->renderSort($Page->user_level) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody>
<?php
if ($Page->ExportAll && $Page->isExport()) {
    $Page->StopRecord = $Page->TotalRecords;
} else {
    // Set the last record to display
    if ($Page->TotalRecords > $Page->StartRecord + $Page->DisplayRecords - 1) {
        $Page->StopRecord = $Page->StartRecord + $Page->DisplayRecords - 1;
    } else {
        $Page->StopRecord = $Page->TotalRecords;
    }
}
$Page->RecordCount = $Page->StartRecord - 1;
if ($Page->Recordset && !$Page->Recordset->EOF) {
    // Nothing to do
} elseif (!$Page->AllowAddDeleteRow && $Page->StopRecord == 0) {
    $Page->StopRecord = $Page->GridAddRowCount;
}

// Initialize aggregate
$Page->RowType = ROWTYPE_AGGREGATEINIT;
$Page->resetAttributes();
$Page->renderRow();
while ($Page->RecordCount < $Page->StopRecord) {
    $Page->RecordCount++;
    if ($Page->RecordCount >= $Page->StartRecord) {
        $Page->RowCount++;

        // Set up key count
        $Page->KeyCount = $Page->RowIndex;

        // Init row class and style
        $Page->resetAttributes();
        $Page->CssClass = "";
        if ($Page->isGridAdd()) {
            $Page->loadRowValues(); // Load default values
            $Page->OldKey = "";
            $Page->setKey($Page->OldKey);
        } else {
            $Page->loadRowValues($Page->Recordset); // Load row values
            if ($Page->isGridEdit()) {
                $Page->OldKey = $Page->getKey(true); // Get from CurrentValue
                $Page->setKey($Page->OldKey);
            }
        }
        $Page->RowType = ROWTYPE_VIEW; // Render view

        // Set up row id / data-rowindex
        $Page->RowAttrs->merge(["data-rowindex" => $Page->RowCount, "id" => "r" . $Page->RowCount . "_v_php_ms_login", "data-rowtype" => $Page->RowType]);

        // Render row
        $Page->renderRow();

        // Render list options
        $Page->renderListOptions();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->lg_nik->Visible) { // lg_nik ?>
        <td data-name="lg_nik" <?= $Page->lg_nik->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_nik">
<span<?= $Page->lg_nik->viewAttributes() ?>>
<?= $Page->lg_nik->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_name->Visible) { // lg_name ?>
        <td data-name="lg_name" <?= $Page->lg_name->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_name">
<span<?= $Page->lg_name->viewAttributes() ?>>
<?= $Page->lg_name->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_password->Visible) { // lg_password ?>
        <td data-name="lg_password" <?= $Page->lg_password->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_password">
<span<?= $Page->lg_password->viewAttributes() ?>>
<?= $Page->lg_password->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->description->Visible) { // description ?>
        <td data-name="description" <?= $Page->description->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_description">
<span<?= $Page->description->viewAttributes() ?>>
<?= $Page->description->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->sectionParent->Visible) { // sectionParent ?>
        <td data-name="sectionParent" <?= $Page->sectionParent->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_sectionParent">
<span<?= $Page->sectionParent->viewAttributes() ?>>
<?= $Page->sectionParent->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_location->Visible) { // lg_location ?>
        <td data-name="lg_location" <?= $Page->lg_location->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_location">
<span<?= $Page->lg_location->viewAttributes() ?>>
<?= $Page->lg_location->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_product->Visible) { // lg_product ?>
        <td data-name="lg_product" <?= $Page->lg_product->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_product">
<span<?= $Page->lg_product->viewAttributes() ?>>
<?= $Page->lg_product->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_email_aio->Visible) { // lg_email_aio ?>
        <td data-name="lg_email_aio" <?= $Page->lg_email_aio->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_email_aio">
<span<?= $Page->lg_email_aio->viewAttributes() ?>>
<?= $Page->lg_email_aio->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_email_private->Visible) { // lg_email_private ?>
        <td data-name="lg_email_private" <?= $Page->lg_email_private->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_email_private">
<span<?= $Page->lg_email_private->viewAttributes() ?>>
<?= $Page->lg_email_private->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->phone->Visible) { // phone ?>
        <td data-name="phone" <?= $Page->phone->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_phone">
<span<?= $Page->phone->viewAttributes() ?>>
<?= $Page->phone->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->lg_aktif->Visible) { // lg_aktif ?>
        <td data-name="lg_aktif" <?= $Page->lg_aktif->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_lg_aktif">
<span<?= $Page->lg_aktif->viewAttributes() ?>>
<?= $Page->lg_aktif->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->n_photo->Visible) { // n_photo ?>
        <td data-name="n_photo" <?= $Page->n_photo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_n_photo">
<span<?= $Page->n_photo->viewAttributes() ?>>
<?= $Page->n_photo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->user_level->Visible) { // user_level ?>
        <td data-name="user_level" <?= $Page->user_level->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_v_php_ms_login_user_level">
<span<?= $Page->user_level->viewAttributes() ?>>
<?= $Page->user_level->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    }
    if (!$Page->isGridAdd()) {
        $Page->Recordset->moveNext();
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$Page->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close recordset
if ($Page->Recordset) {
    $Page->Recordset->close();
}
?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($Page->TotalRecords == 0 && !$Page->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("v_php_ms_login");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
