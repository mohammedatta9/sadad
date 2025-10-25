<div class="modal-header bg-warning ">
    <h4 class="modal-title text-white" id="ceratModal">تعديل فاتورة {{$purchase->invoice_number}} </h4>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="X"></button>
</div>
<div class="modal-body">
    <form class="purchaseEditForm" data-id="{{ $purchase->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
          <x-input-field label="{{ __('الأسم كاملا') }}" name="name" value="{{ old('name',$purchase->account->name) }}" required="true"
                col="4" maxLength="200" readonly />
            <x-input-field label="{{ __('رقم الهاتف') }}" type="number" required="true" name="phone"
                value="{{ old('phone', $purchase->account->phone) }}" col="4" maxLength="20" readonly/>
            <hr>
            <x-input-field label="{{ __('اجمالي الفاتورة') }}" type="number" name="total_amount" value="{{ old('total_amount',$purchase->total_amount) }}"
                required="true" col="4" maxLength="200" />
            <x-input-field label="{{ __('المبلغ المدفوع') }}" type="number" required="true" name="paid_amount"
                value="{{ old('paid_amount',$purchase->paid_amount) }}" col="4" maxLength="20" />
            <hr>
            <x-input-field label="{{ __(' حساب البنك - اختياري') }}" type="number" name="bank_account" value="{{ old('bank_account' , $purchase->transaction->bank_account) }}"
               col="4" maxLength="20" readonly/>

            <hr>
            <x-textarea-field label="{{ __('ملاحظات - اختياري') }}" name="notes" value="{{ old('notes', $purchase->notes) }}"
                col="12" maxLength="2000" />
        </div>

        <div class="row">
            <div class="col-12">
                <button class="btn btn-primary" id="#save">{{ __('Save') }}</button>
            </div>
        </div>
    </form>
</div>
