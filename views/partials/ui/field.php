<?php
/** Labelled text field with its error message. Passwords are never filled in again. */
/**
 * @var string $id Also the submitted name. @var string $label @var string $type @var string $autocomplete
 * @var string $value @var ?string $error @var ?string $hint @var bool $autofocus @var int $maxlength
 * @var bool $required @var string $inputmode
 */
$value ??= '';
$error ??= null;
$hint ??= null;
$autofocus ??= false;
$maxlength ??= 0;
$required ??= true;
$inputmode ??= '';
$isPassword = $type === 'password';
$describedBy = implode(' ', array_filter([$error !== null ? "$id-error" : null, $hint !== null ? "$id-hint" : null]));
?>
<div>
    <label for="<?= e($id) ?>" class="block"><?= e($label) ?></label>
    <div class="relative">
        <input id="<?= e($id) ?>" name="<?= e($id) ?>" type="<?= e($type) ?>" autocomplete="<?= e($autocomplete) ?>" <?= $required ? 'required' : '' ?> <?= $inputmode !== '' ? 'inputmode="' . e($inputmode) . '"' : '' ?>
               <?= $maxlength ? 'maxlength="' . e($maxlength) . '"' : '' ?> <?= $type === 'email' ? 'autocapitalize="none" spellcheck="false"' : '' ?> <?= $isPassword ? '' : 'value="' . e($value) . '"' ?>
               <?= $error !== null ? 'aria-invalid="true"' : '' ?> <?= $describedBy !== '' ? 'aria-describedby="' . e($describedBy) . '"' : '' ?> <?= $autofocus ? 'autofocus' : '' ?> class="field w-full rounded-none <?= $isPassword ? 'pr-12' : '' ?>">
        <?php if ($isPassword): ?>
            <button type="button" hidden data-password-toggle aria-controls="<?= e($id) ?>" aria-pressed="false" aria-label="แสดง<?= e($label) ?>" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-standard hover:text-text-secondary-strong [&[hidden]]:hidden">
                <span data-show class="contents [&[hidden]]:hidden"><?= icon('eye') ?></span><span data-hide hidden class="contents [&[hidden]]:hidden"><?= icon('eye-off') ?></span>
            </button>
        <?php endif ?>
    </div>
    <?php if ($error !== null): ?><p id="<?= e($id) ?>-error" class="mt-2 text-small text-status-error"><?= e($error) ?></p><?php endif ?>
    <?php if ($hint !== null): ?><p id="<?= e($id) ?>-hint" class="mt-2 text-small text-text-secondary-strong"><?= e($hint) ?></p><?php endif ?>
</div>
