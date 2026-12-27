<dialog data-confirm-modal aria-labelledby="confirm-modal-title" aria-describedby="confirm-modal-body" class="confirm-modal m-auto w-[calc(100%-2rem)] max-w-md rounded-card border border-border-default bg-bg-surface p-0 text-text-primary shadow-overlay">
    <div class="p-6">
        <div class="flex items-start gap-4">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-primary-soft text-status-error">
                <?= icon('circle-alert', 'size-5') ?>
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex items-start justify-between gap-3">
                    <h2 id="confirm-modal-title" data-confirm-title class="text-h3 font-bold">ยืนยันการดำเนินการ</h2>
                    <button type="button" data-confirm-cancel aria-label="ปิดหน้าต่าง" class="-mt-1 -mr-1.5 flex size-9 shrink-0 items-center justify-center rounded-standard text-text-secondary-strong transition-colors hover:bg-bg-subtle hover:text-text-primary"><?= icon('x', 'size-4') ?></button>
                </div>
                <p id="confirm-modal-body" data-confirm-body class="mt-2 text-small text-text-secondary-strong"></p>
            </div>
        </div>
        <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
            <button type="button" data-confirm-cancel class="btn btn-outline h-11 px-5 text-small">ยกเลิก</button>
            <button type="button" data-confirm-ok class="btn h-11 bg-status-error px-5 text-small font-bold text-text-on-brand hover:bg-brand-primary-hover active:bg-brand-primary-pressed">ยืนยัน</button>
        </div>
    </div>
</dialog>
