<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$LogCctvSearch = &$Page;
?>
<script>
var currentForm, currentPageID;
var flog_cctvsearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object for search
    <?php if ($Page->IsModal) { ?>
    flog_cctvsearch = currentAdvancedSearchForm = new ew.Form("flog_cctvsearch", "search");
    <?php } else { ?>
    flog_cctvsearch = currentForm = new ew.Form("flog_cctvsearch", "search");
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var currentTable = <?= JsonEncode(GetClientVar("tables", "log_cctv")) ?>,
        fields = currentTable.fields;
    flog_cctvsearch.addFields([
        ["id", [ew.Validators.integer], fields.id.isInvalid],
        ["id_cctv", [], fields.id_cctv.isInvalid],
        ["time", [ew.Validators.datetime(0)], fields.time.isInvalid],
        ["status", [], fields.status.isInvalid]
    ]);

    // Set invalid fields
    $(function() {
        flog_cctvsearch.setInvalid();
    });

    // Validate form
    flog_cctvsearch.validate = function () {
        if (!this.validateRequired)
            return true; // Ignore validation
        var fobj = this.getForm(),
            $fobj = $(fobj),
            rowIndex = "";
        $fobj.data("rowindex", rowIndex);

        // Validate fields
        if (!this.validateFields(rowIndex))
            return false;

        // Call Form_CustomValidate event
        if (!this.customValidate(fobj)) {
            this.focus();
            return false;
        }
        return true;
    }

    // Form_CustomValidate
    flog_cctvsearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    flog_cctvsearch.validateRequired = <?= Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

    // Dynamic selection lists
    flog_cctvsearch.lists.id_cctv = <?= $Page->id_cctv->toClientList($Page) ?>;
    flog_cctvsearch.lists.status = <?= $Page->status->toClientList($Page) ?>;
    loadjs.done("flog_cctvsearch");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="flog_cctvsearch" id="flog_cctvsearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="log_cctv">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id" class="form-group row">
        <label for="x_id" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_cctv_id"><?= $Page->id->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id" id="z_id" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id->cellAttributes() ?>>
            <span id="el_log_cctv_id" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->id->getInputTextType() ?>" data-table="log_cctv" data-field="x_id" name="x_id" id="x_id" placeholder="<?= HtmlEncode($Page->id->getPlaceHolder()) ?>" value="<?= $Page->id->EditValue ?>"<?= $Page->id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->id->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->id_cctv->Visible) { // id_cctv ?>
    <div id="r_id_cctv" class="form-group row">
        <label for="x_id_cctv" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_cctv_id_cctv"><?= $Page->id_cctv->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id_cctv" id="z_id_cctv" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id_cctv->cellAttributes() ?>>
            <span id="el_log_cctv_id_cctv" class="ew-search-field ew-search-field-single">
    <select
        id="x_id_cctv"
        name="x_id_cctv"
        class="form-control ew-select<?= $Page->id_cctv->isInvalidClass() ?>"
        data-select2-id="log_cctv_x_id_cctv"
        data-table="log_cctv"
        data-field="x_id_cctv"
        data-value-separator="<?= $Page->id_cctv->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->id_cctv->getPlaceHolder()) ?>"
        <?= $Page->id_cctv->editAttributes() ?>>
        <?= $Page->id_cctv->selectOptionListHtml("x_id_cctv") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->id_cctv->getErrorMessage(false) ?></div>
<?= $Page->id_cctv->Lookup->getParamTag($Page, "p_x_id_cctv") ?>
<script>
loadjs.ready("head", function() {
    var el = document.querySelector("select[data-select2-id='log_cctv_x_id_cctv']"),
        options = { name: "x_id_cctv", selectId: "log_cctv_x_id_cctv", language: ew.LANGUAGE_ID, dir: ew.IS_RTL ? "rtl" : "ltr" };
    options.dropdownParent = $(el).closest("#ew-modal-dialog, #ew-add-opt-dialog")[0];
    Object.assign(options, ew.vars.tables.log_cctv.fields.id_cctv.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->time->Visible) { // time ?>
    <div id="r_time" class="form-group row">
        <label for="x_time" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_cctv_time"><?= $Page->time->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_time" id="z_time" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->time->cellAttributes() ?>>
            <span id="el_log_cctv_time" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->time->getInputTextType() ?>" data-table="log_cctv" data-field="x_time" name="x_time" id="x_time" placeholder="<?= HtmlEncode($Page->time->getPlaceHolder()) ?>" value="<?= $Page->time->EditValue ?>"<?= $Page->time->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->time->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status" class="form-group row">
        <label for="x_status" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_cctv_status"><?= $Page->status->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_status" id="z_status" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->status->cellAttributes() ?>>
            <span id="el_log_cctv_status" class="ew-search-field ew-search-field-single">
    <select
        id="x_status"
        name="x_status"
        class="form-control ew-select<?= $Page->status->isInvalidClass() ?>"
        data-select2-id="log_cctv_x_status"
        data-table="log_cctv"
        data-field="x_status"
        data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->status->getPlaceHolder()) ?>"
        <?= $Page->status->editAttributes() ?>>
        <?= $Page->status->selectOptionListHtml("x_status") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->status->getErrorMessage(false) ?></div>
<script>
loadjs.ready("head", function() {
    var el = document.querySelector("select[data-select2-id='log_cctv_x_status']"),
        options = { name: "x_status", selectId: "log_cctv_x_status", language: ew.LANGUAGE_ID, dir: ew.IS_RTL ? "rtl" : "ltr" };
    options.data = ew.vars.tables.log_cctv.fields.status.lookupOptions;
    options.dropdownParent = $(el).closest("#ew-modal-dialog, #ew-add-opt-dialog")[0];
    Object.assign(options, ew.vars.tables.log_cctv.fields.status.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
        </div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
        <button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("Search") ?></button>
        <button class="btn btn-default ew-btn" name="btn-reset" id="btn-reset" type="button" onclick="location.reload();"><?= $Language->phrase("Reset") ?></button>
    </div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("log_cctv");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
