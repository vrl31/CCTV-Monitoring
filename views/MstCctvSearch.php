<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$MstCctvSearch = &$Page;
?>
<script>
var currentForm, currentPageID;
var fmst_cctvsearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object for search
    <?php if ($Page->IsModal) { ?>
    fmst_cctvsearch = currentAdvancedSearchForm = new ew.Form("fmst_cctvsearch", "search");
    <?php } else { ?>
    fmst_cctvsearch = currentForm = new ew.Form("fmst_cctvsearch", "search");
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var currentTable = <?= JsonEncode(GetClientVar("tables", "mst_cctv")) ?>,
        fields = currentTable.fields;
    fmst_cctvsearch.addFields([
        ["id", [ew.Validators.integer], fields.id.isInvalid],
        ["nama", [], fields.nama.isInvalid],
        ["ip", [], fields.ip.isInvalid],
        ["id_nvr", [], fields.id_nvr.isInvalid],
        ["created_at", [ew.Validators.datetime(0)], fields.created_at.isInvalid],
        ["created_by", [], fields.created_by.isInvalid],
        ["updated_at", [ew.Validators.datetime(0)], fields.updated_at.isInvalid],
        ["updated_by", [], fields.updated_by.isInvalid]
    ]);

    // Set invalid fields
    $(function() {
        fmst_cctvsearch.setInvalid();
    });

    // Validate form
    fmst_cctvsearch.validate = function () {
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
    fmst_cctvsearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fmst_cctvsearch.validateRequired = <?= Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

    // Dynamic selection lists
    fmst_cctvsearch.lists.id_nvr = <?= $Page->id_nvr->toClientList($Page) ?>;
    loadjs.done("fmst_cctvsearch");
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
<form name="fmst_cctvsearch" id="fmst_cctvsearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="mst_cctv">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id" class="form-group row">
        <label for="x_id" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_id"><?= $Page->id->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id" id="z_id" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id->cellAttributes() ?>>
            <span id="el_mst_cctv_id" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->id->getInputTextType() ?>" data-table="mst_cctv" data-field="x_id" name="x_id" id="x_id" placeholder="<?= HtmlEncode($Page->id->getPlaceHolder()) ?>" value="<?= $Page->id->EditValue ?>"<?= $Page->id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->id->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->nama->Visible) { // nama ?>
    <div id="r_nama" class="form-group row">
        <label for="x_nama" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_nama"><?= $Page->nama->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nama" id="z_nama" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->nama->cellAttributes() ?>>
            <span id="el_mst_cctv_nama" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nama->getInputTextType() ?>" data-table="mst_cctv" data-field="x_nama" name="x_nama" id="x_nama" size="30" maxlength="225" placeholder="<?= HtmlEncode($Page->nama->getPlaceHolder()) ?>" value="<?= $Page->nama->EditValue ?>"<?= $Page->nama->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nama->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->ip->Visible) { // ip ?>
    <div id="r_ip" class="form-group row">
        <label for="x_ip" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_ip"><?= $Page->ip->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_ip" id="z_ip" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->ip->cellAttributes() ?>>
            <span id="el_mst_cctv_ip" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->ip->getInputTextType() ?>" data-table="mst_cctv" data-field="x_ip" name="x_ip" id="x_ip" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->ip->getPlaceHolder()) ?>" value="<?= $Page->ip->EditValue ?>"<?= $Page->ip->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ip->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->id_nvr->Visible) { // id_nvr ?>
    <div id="r_id_nvr" class="form-group row">
        <label for="x_id_nvr" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_id_nvr"><?= $Page->id_nvr->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id_nvr" id="z_id_nvr" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id_nvr->cellAttributes() ?>>
            <span id="el_mst_cctv_id_nvr" class="ew-search-field ew-search-field-single">
    <select
        id="x_id_nvr"
        name="x_id_nvr"
        class="form-control ew-select<?= $Page->id_nvr->isInvalidClass() ?>"
        data-select2-id="mst_cctv_x_id_nvr"
        data-table="mst_cctv"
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
    var el = document.querySelector("select[data-select2-id='mst_cctv_x_id_nvr']"),
        options = { name: "x_id_nvr", selectId: "mst_cctv_x_id_nvr", language: ew.LANGUAGE_ID, dir: ew.IS_RTL ? "rtl" : "ltr" };
    options.dropdownParent = $(el).closest("#ew-modal-dialog, #ew-add-opt-dialog")[0];
    Object.assign(options, ew.vars.tables.mst_cctv.fields.id_nvr.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <div id="r_created_at" class="form-group row">
        <label for="x_created_at" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_created_at"><?= $Page->created_at->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_created_at" id="z_created_at" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->created_at->cellAttributes() ?>>
            <span id="el_mst_cctv_created_at" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->created_at->getInputTextType() ?>" data-table="mst_cctv" data-field="x_created_at" name="x_created_at" id="x_created_at" placeholder="<?= HtmlEncode($Page->created_at->getPlaceHolder()) ?>" value="<?= $Page->created_at->EditValue ?>"<?= $Page->created_at->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->created_at->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->created_by->Visible) { // created_by ?>
    <div id="r_created_by" class="form-group row">
        <label for="x_created_by" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_created_by"><?= $Page->created_by->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_created_by" id="z_created_by" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->created_by->cellAttributes() ?>>
            <span id="el_mst_cctv_created_by" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->created_by->getInputTextType() ?>" data-table="mst_cctv" data-field="x_created_by" name="x_created_by" id="x_created_by" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->created_by->getPlaceHolder()) ?>" value="<?= $Page->created_by->EditValue ?>"<?= $Page->created_by->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->created_by->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->updated_at->Visible) { // updated_at ?>
    <div id="r_updated_at" class="form-group row">
        <label for="x_updated_at" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_updated_at"><?= $Page->updated_at->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_updated_at" id="z_updated_at" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->updated_at->cellAttributes() ?>>
            <span id="el_mst_cctv_updated_at" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->updated_at->getInputTextType() ?>" data-table="mst_cctv" data-field="x_updated_at" name="x_updated_at" id="x_updated_at" placeholder="<?= HtmlEncode($Page->updated_at->getPlaceHolder()) ?>" value="<?= $Page->updated_at->EditValue ?>"<?= $Page->updated_at->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->updated_at->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->updated_by->Visible) { // updated_by ?>
    <div id="r_updated_by" class="form-group row">
        <label for="x_updated_by" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_cctv_updated_by"><?= $Page->updated_by->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_updated_by" id="z_updated_by" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->updated_by->cellAttributes() ?>>
            <span id="el_mst_cctv_updated_by" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->updated_by->getInputTextType() ?>" data-table="mst_cctv" data-field="x_updated_by" name="x_updated_by" id="x_updated_by" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->updated_by->getPlaceHolder()) ?>" value="<?= $Page->updated_by->EditValue ?>"<?= $Page->updated_by->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->updated_by->getErrorMessage(false) ?></div>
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
    ew.addEventHandlers("mst_cctv");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
