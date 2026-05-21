<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$LogNvrSearch = &$Page;
?>
<script>
var currentForm, currentPageID;
var flog_nvrsearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object for search
    <?php if ($Page->IsModal) { ?>
    flog_nvrsearch = currentAdvancedSearchForm = new ew.Form("flog_nvrsearch", "search");
    <?php } else { ?>
    flog_nvrsearch = currentForm = new ew.Form("flog_nvrsearch", "search");
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var currentTable = <?= JsonEncode(GetClientVar("tables", "log_nvr")) ?>,
        fields = currentTable.fields;
    flog_nvrsearch.addFields([
        ["id", [ew.Validators.integer], fields.id.isInvalid],
        ["id_nvr", [], fields.id_nvr.isInvalid],
        ["time", [ew.Validators.datetime(0)], fields.time.isInvalid],
        ["status", [], fields.status.isInvalid]
    ]);

    // Set invalid fields
    $(function() {
        flog_nvrsearch.setInvalid();
    });

    // Validate form
    flog_nvrsearch.validate = function () {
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
    flog_nvrsearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    flog_nvrsearch.validateRequired = <?= Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

    // Dynamic selection lists
    flog_nvrsearch.lists.id_nvr = <?= $Page->id_nvr->toClientList($Page) ?>;
    flog_nvrsearch.lists.status = <?= $Page->status->toClientList($Page) ?>;
    loadjs.done("flog_nvrsearch");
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
<form name="flog_nvrsearch" id="flog_nvrsearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="log_nvr">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id" class="form-group row">
        <label for="x_id" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_nvr_id"><?= $Page->id->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id" id="z_id" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id->cellAttributes() ?>>
            <span id="el_log_nvr_id" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->id->getInputTextType() ?>" data-table="log_nvr" data-field="x_id" name="x_id" id="x_id" placeholder="<?= HtmlEncode($Page->id->getPlaceHolder()) ?>" value="<?= $Page->id->EditValue ?>"<?= $Page->id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->id->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->id_nvr->Visible) { // id_nvr ?>
    <div id="r_id_nvr" class="form-group row">
        <label for="x_id_nvr" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_nvr_id_nvr"><?= $Page->id_nvr->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id_nvr" id="z_id_nvr" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id_nvr->cellAttributes() ?>>
            <span id="el_log_nvr_id_nvr" class="ew-search-field ew-search-field-single">
    <select
        id="x_id_nvr"
        name="x_id_nvr"
        class="form-control ew-select<?= $Page->id_nvr->isInvalidClass() ?>"
        data-select2-id="log_nvr_x_id_nvr"
        data-table="log_nvr"
        data-field="x_id_nvr"
        data-value-separator="<?= $Page->id_nvr->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->id_nvr->getPlaceHolder()) ?>"
        <?= $Page->id_nvr->editAttributes() ?>>
        <?= $Page->id_nvr->selectOptionListHtml("x_id_nvr") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->id_nvr->getErrorMessage(false) ?></div>
<?= $Page->id_nvr->Lookup->getParamTag($Page, "p_x_id_nvr") ?>
<script>
loadjs.ready("head", function() {
    var el = document.querySelector("select[data-select2-id='log_nvr_x_id_nvr']"),
        options = { name: "x_id_nvr", selectId: "log_nvr_x_id_nvr", language: ew.LANGUAGE_ID, dir: ew.IS_RTL ? "rtl" : "ltr" };
    options.dropdownParent = $(el).closest("#ew-modal-dialog, #ew-add-opt-dialog")[0];
    Object.assign(options, ew.vars.tables.log_nvr.fields.id_nvr.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->time->Visible) { // time ?>
    <div id="r_time" class="form-group row">
        <label for="x_time" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_nvr_time"><?= $Page->time->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_time" id="z_time" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->time->cellAttributes() ?>>
            <span id="el_log_nvr_time" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->time->getInputTextType() ?>" data-table="log_nvr" data-field="x_time" name="x_time" id="x_time" placeholder="<?= HtmlEncode($Page->time->getPlaceHolder()) ?>" value="<?= $Page->time->EditValue ?>"<?= $Page->time->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->time->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->status->Visible) { // status ?>
    <div id="r_status" class="form-group row">
        <label for="x_status" class="<?= $Page->LeftColumnClass ?>"><span id="elh_log_nvr_status"><?= $Page->status->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_status" id="z_status" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->status->cellAttributes() ?>>
            <span id="el_log_nvr_status" class="ew-search-field ew-search-field-single">
    <select
        id="x_status"
        name="x_status"
        class="form-control ew-select<?= $Page->status->isInvalidClass() ?>"
        data-select2-id="log_nvr_x_status"
        data-table="log_nvr"
        data-field="x_status"
        data-value-separator="<?= $Page->status->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->status->getPlaceHolder()) ?>"
        <?= $Page->status->editAttributes() ?>>
        <?= $Page->status->selectOptionListHtml("x_status") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->status->getErrorMessage(false) ?></div>
<script>
loadjs.ready("head", function() {
    var el = document.querySelector("select[data-select2-id='log_nvr_x_status']"),
        options = { name: "x_status", selectId: "log_nvr_x_status", language: ew.LANGUAGE_ID, dir: ew.IS_RTL ? "rtl" : "ltr" };
    options.data = ew.vars.tables.log_nvr.fields.status.lookupOptions;
    options.dropdownParent = $(el).closest("#ew-modal-dialog, #ew-add-opt-dialog")[0];
    Object.assign(options, ew.vars.tables.log_nvr.fields.status.selectOptions);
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
    ew.addEventHandlers("log_nvr");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
