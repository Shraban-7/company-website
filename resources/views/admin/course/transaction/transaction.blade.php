<div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}Label"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">{{ $modalTitle }}</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if ($status == 0)
                    <div class="container">
                        <div class="text-center p-4">Payment Pending</div>
                        <div class="row">
                            <div class="col d-flex justify-content-center">
                                <form
                                    action="{{ route('registration-transaction.update', ['id' => $registration->transaction_status->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="1">
                                    <button class="btn btn-success" type="submit">Approave</button>
                                </form>
                            </div>
                            <div class="col d-flex justify-content-center">
                                <a href="" class="btn btn-danger">Reject</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="container">
                        <div class="row d-flex justify-content-center">
                            <div class="col-sm-3">Payment Method</div>
                            <div class="col-sm-8">
                                @php
                                    $method = $registration->transaction_status->transaction_method;
                                    if ($method == 1) {
                                        echo 'Bkash';
                                    } elseif ($method == 2) {
                                        echo 'Nagad';
                                    } elseif ($methd == 3) {
                                        echo 'Rocket';
                                    } else {
                                        echo 'Bank';
                                    }
                                @endphp
                            </div>
                        </div>

                        <div class="row d-flex justify-content-center">
                            <div class="col-sm-3">From Number</div>
                            <div class="col-sm-8">{{ $registration->transaction_status->from_number }}</div>
                        </div>

                        <div class="row d-flex justify-content-center">
                            <div class="col-sm-3">To Number</div>
                            <div class="col-sm-8">{{ $registration->transaction_status->to_number }}</div>
                        </div>

                        <div class="row d-flex justify-content-center">
                            <div class="col-sm-3">Transaction Code</div>
                            <div class="col-sm-8">{{ $registration->transaction_status->transaction_code }}</div>
                        </div>

                        <div class="row d-flex justify-content-center">
                            <div class="col-sm-3">Proof</div>
                            <div class="col-sm-8">
                                <img src="{{ asset($registration->transaction_status->transaction_screenshot) }}"
                                    alt="" width="300px" height="300px">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col d-flex justify-content-center">
                                <form
                                    action="{{ route('registration-transaction.update', ['id' => $registration->transaction_status->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="1">
                                    <button class="btn btn-success" type="submit">Approave</button>
                                </form>
                            </div>
                            <div class="col d-flex justify-content-center">
                                <a href="" class="btn btn-danger">Reject</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
