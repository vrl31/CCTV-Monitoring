<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$LogNvrDelete = &$Page;
?>
<script>
var currentForm, currentPageID;
var flog_nvrdelete;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object
    currentPageID = ew.PAGE_ID = "delete";
    flog_nvrdelete = currentForm = new ew.Form("flog_nvrdelete", "delete");
    loadjs.done("flog_nvrdelete");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<script>
if (!ew.vars.tables.log_nvr) ew.vars.tables.log_nvr = <?= JsonEncode(GetClientVar("tables", "log_nvr")) ?>;
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="flog_nvrdelete" id="flog_nvrdelete" class="form-inline ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="log_nvr">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->id_nvr->Visible) { // id_nvr ?>
        <th class="<?= $Page->id_nvr->headerCellClass() ?>"><span id="elh_log_nvr_id_nvr" class="log_nvr_id_nvr"><?= $Page->id_nvr->caption() ?></span></th>
<?php } ?>
<?php if ($Page->time->Visible) { // time ?>
        <th class="<?= $Page->time->headerCellClass() ?>"><span id="elh_log_nvr_time" class="log_nvr_time"><?= $Page->time->caption() ?></span></th>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
        <th class="<?= $Page->status->headerCellClass() ?>"><span id="elh_log_nvr_status" class="log_nvr_status"><?= $Page->status->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while (!$Page->Recordset->EOF) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = ROWTYPE_VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->Recordset);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->id_nvr->Visible) { // id_nvr ?>
        <td <?= $Page->id_nvr->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_log_nvr_id_nvr" class="log_nvr_id_nvr">
<span<?= $Page->id_nvr->viewAttributes() ?>>
<?= $Page->id_nvr->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->time->Visible) { // time ?>
        <td <?= $Page->time->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_log_nvr_time" class="log_nvr_time">
<span<?= $Page->time->viewAttributes() ?>>
<?= $Page->time->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
        <td <?= $Page->status->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_log_nvr_status" class="log_nvr_status">
<span<?= $Page->status->viewAttributes() ?>>
<?= $Page->status->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
    $Page->Recordset->moveNext();
}
$Page->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
