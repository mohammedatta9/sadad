<div class="modal-header">
    <h4 class="modal-title" id="ceratModal">{{ __('تعديل بيانات عميل') }} </h4>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="X"></button>
</div>
<div class="modal-body">
    <form class="accountEditForm" data-id="{{ $account->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <x-select-field label="{{ __('مورد\زبون') }}" name="type" :options="[
                'customer' => 'زبون',
                'supplier' => 'مورد',
            ]" class="field-type"
                value="{{ old('type', $account->type) }}" col="4" required="true" />
            <x-input-field label="{{ __('الأسم كاملا') }}" name="name" value="{{ old('name', $account->name) }}"
                required="true" col="4" maxLength="200" />
            <x-input-field label="{{ __('رقم الهاتف') }}" type="number" required="true" name="phone"
                value="{{ old('phone', $account->phone) }}" col="4" maxLength="20" />
            <hr>
            <x-input-field label="{{ __(' حساب البنك') }}" name="bank_account"
                value="{{ old('bank_account', $account->bank_account) }}" required="true" col="4"
                maxLength="20" />

            <x-input-field label="{{ __('هاتف صاحب الحساب - اختياري') }}" name="phone_account"
                value="{{ old('phone_account', $account->phone_account) }}" col="4" maxLength="20" />

            <x-input-field label="{{ __('اسم صاحب الحساب - اختياري') }}" name="name_account"
                value="{{ old('name_account', $account->name_account) }}" col="4" maxLength="200" />
            <hr>
            <x-textarea-field label="{{ __('ملاحظات - اختياري') }}" name="notes"
                value="{{ old('notes', $account->notes) }}" col="12" maxLength="2000" />
            <hr>
            <div class="col-12 mb-3">
                <strong>{{ __('الرصيد الحالي') }}: </strong>
                {{ $account->getBalanceStatusAttribute() }}
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <button class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </div>
    </form>
</div>
