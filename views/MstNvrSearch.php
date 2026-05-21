<?php

namespace PHPMaker2021\Xixitivi;

// Page object
$MstNvrSearch = &$Page;
?>
<script>
var currentForm, currentPageID;
var fmst_nvrsearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready("head", function () {
    var $ = jQuery;
    // Form object for search
    <?php if ($Page->IsModal) { ?>
    fmst_nvrsearch = currentAdvancedSearchForm = new ew.Form("fmst_nvrsearch", "search");
    <?php } else { ?>
    fmst_nvrsearch = currentForm = new ew.Form("fmst_nvrsearch", "search");
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var currentTable = <?= JsonEncode(GetClientVar("tables", "mst_nvr")) ?>,
        fields = currentTable.fields;
    fmst_nvrsearch.addFields([
        ["id", [ew.Validators.integer], fields.id.isInvalid],
        ["name", [], fields.name.isInvalid],
        ["ip", [], fields.ip.isInvalid],
        ["desc", [], fields.desc.isInvalid],
        ["created_at", [ew.Validators.datetime(0)], fields.created_at.isInvalid],
        ["created_by", [], fields.created_by.isInvalid],
        ["updated_at", [ew.Validators.datetime(0)], fields.updated_at.isInvalid],
        ["updated_by", [], fields.updated_by.isInvalid]
    ]);

    // Set invalid fields
    $(function() {
        fmst_nvrsearch.setInvalid();
    });

    // Validate form
    fmst_nvrsearch.validate = function () {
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
    fmst_nvrsearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fmst_nvrsearch.validateRequired = <?= Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

    // Dynamic selection lists
    loadjs.done("fmst_nvrsearch");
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
<form name="fmst_nvrsearch" id="fmst_nvrsearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="mst_nvr">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id" class="form-group row">
        <label for="x_id" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_id"><?= $Page->id->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_id" id="z_id" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->id->cellAttributes() ?>>
            <span id="el_mst_nvr_id" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->id->getInputTextType() ?>" data-table="mst_nvr" data-field="x_id" name="x_id" id="x_id" placeholder="<?= HtmlEncode($Page->id->getPlaceHolder()) ?>" value="<?= $Page->id->EditValue ?>"<?= $Page->id->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->id->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->name->Visible) { // name ?>
    <div id="r_name" class="form-group row">
        <label for="x_name" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_name"><?= $Page->name->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_name" id="z_name" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->name->cellAttributes() ?>>
            <span id="el_mst_nvr_name" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->name->getInputTextType() ?>" data-table="mst_nvr" data-field="x_name" name="x_name" id="x_name" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->name->getPlaceHolder()) ?>" value="<?= $Page->name->EditValue ?>"<?= $Page->name->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->name->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->ip->Visible) { // ip ?>
    <div id="r_ip" class="form-group row">
        <label for="x_ip" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_ip"><?= $Page->ip->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_ip" id="z_ip" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->ip->cellAttributes() ?>>
            <span id="el_mst_nvr_ip" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->ip->getInputTextType() ?>" data-table="mst_nvr" data-field="x_ip" name="x_ip" id="x_ip" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->ip->getPlaceHolder()) ?>" value="<?= $Page->ip->EditValue ?>"<?= $Page->ip->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ip->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->desc->Visible) { // desc ?>
    <div id="r_desc" class="form-group row">
        <label for="x_desc" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_desc"><?= $Page->desc->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_desc" id="z_desc" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->desc->cellAttributes() ?>>
            <span id="el_mst_nvr_desc" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->desc->getInputTextType() ?>" data-table="mst_nvr" data-field="x_desc" name="x_desc" id="x_desc" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->desc->getPlaceHolder()) ?>" value="<?= $Page->desc->EditValue ?>"<?= $Page->desc->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->desc->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->created_at->Visible) { // created_at ?>
    <div id="r_created_at" class="form-group row">
        <label for="x_created_at" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_created_at"><?= $Page->created_at->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_created_at" id="z_created_at" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->created_at->cellAttributes() ?>>
            <span id="el_mst_nvr_created_at" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->created_at->getInputTextType() ?>" data-table="mst_nvr" data-field="x_created_at" name="x_created_at" id="x_created_at" placeholder="<?= HtmlEncode($Page->created_at->getPlaceHolder()) ?>" value="<?= $Page->created_at->EditValue ?>"<?= $Page->created_at->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->created_at->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->created_by->Visible) { // created_by ?>
    <div id="r_created_by" class="form-group row">
        <label for="x_created_by" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_created_by"><?= $Page->created_by->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_created_by" id="z_created_by" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->created_by->cellAttributes() ?>>
            <span id="el_mst_nvr_created_by" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->created_by->getInputTextType() ?>" data-table="mst_nvr" data-field="x_created_by" name="x_created_by" id="x_created_by" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->created_by->getPlaceHolder()) ?>" value="<?= $Page->created_by->EditValue ?>"<?= $Page->created_by->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->created_by->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->updated_at->Visible) { // updated_at ?>
    <div id="r_updated_at" class="form-group row">
        <label for="x_updated_at" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_updated_at"><?= $Page->updated_at->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_updated_at" id="z_updated_at" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->updated_at->cellAttributes() ?>>
            <span id="el_mst_nvr_updated_at" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->updated_at->getInputTextType() ?>" data-table="mst_nvr" data-field="x_updated_at" name="x_updated_at" id="x_updated_at" placeholder="<?= HtmlEncode($Page->updated_at->getPlaceHolder()) ?>" value="<?= $Page->updated_at->EditValue ?>"<?= $Page->updated_at->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->updated_at->getErrorMessage(false) ?></div>
</span>
        </div></div>
    </div>
<?php } ?>
<?php if ($Page->updated_by->Visible) { // updated_by ?>
    <div id="r_updated_by" class="form-group row">
        <label for="x_updated_by" class="<?= $Page->LeftColumnClass ?>"><span id="elh_mst_nvr_updated_by"><?= $Page->updated_by->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_updated_by" id="z_updated_by" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>"><div <?= $Page->updated_by->cellAttributes() ?>>
            <span id="el_mst_nvr_updated_by" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->updated_by->getInputTextType() ?>" data-table="mst_nvr" data-field="x_updated_by" name="x_updated_by" id="x_updated_by" size="30" maxlength="100" placeholder="<?= HtmlEncode($Page->updated_by->getPlaceHolder()) ?>" value="<?= $Page->updated_by->EditValue ?>"<?= $Page->updated_by->editAttributes() ?>>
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
    ew.addEventHandlers("mst_nvr");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
