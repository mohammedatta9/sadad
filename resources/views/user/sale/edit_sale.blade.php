<div class="modal-header bg-primary ">
    <h4 class="modal-title text-white" id="ceratModal">تعديل فاتورة {{ $sale->invoice_number }} </h4>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="X"></button>
</div>
<div class="modal-body">
    <form class="saleEditForm" data-id="{{ $sale->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <x-input-field label="{{ __('الأسم كاملا') }}" name="name" value="{{ old('name', $sale->account->name) }}"
                required="true" col="4" maxLength="200" readonly />
            <x-input-field label="{{ __('رقم الهاتف') }}" type="number" required="true" name="phone"
                value="{{ old('phone', $sale->account->phone) }}" col="4" maxLength="20" readonly />
            <x-select-field label="{{ __('كاش\بنكي') }}" name="type" :options="[
                'bank' => 'بنكي',
                'cash' => 'كاش',
            ]" class="field-type"
                value="{{ old('type', $sale->type) }}" col="4" required="true" />
            <hr>
            <x-input-field label="{{ __('اجمالي الفاتورة') }}" type="number" name="total_amount"
                value="{{ old('total_amount', $sale->total_amount) }}" required="true" col="4" maxLength="200" />
            <x-input-field label="{{ __('المبلغ المدفوع') }}" type="number" required="true" name="paid_amount"
                value="{{ old('paid_amount', $sale->paid_amount) }}" col="4" maxLength="20" />
            <hr>
            <x-input-field label="{{ __(' حساب البنك - اختياري') }}" type="number" name="bank_account"
                value="{{ old('bank_account', $sale->transaction->bank_account) }}" col="4" maxLength="20"
                readonly />

            <hr>
            <x-textarea-field label="{{ __('ملاحظات - اختياري') }}" name="notes"
                value="{{ old('notes', $sale->notes) }}" col="12" maxLength="2000" />
        </div>

        <div class="row">
            <div class="col-12">
                <button class="btn btn-primary" id="#save">{{ __('Save') }}</button>
            </div>
        </div>
    </form>
</div>
