<div class="modal fade" id="custom_order_Modal" tabindex="-1"
     aria-labelledby="custom_order_ModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header px-sm-5 pb-1">

                <h5 class="text-capitalize" id="custom_order_ModalLabel">
                    Fill Up The Custom Order Form
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>


            <div class="modal-body px-sm-5">

                <form action="{{ route('custom-order.store') }}"
                      method="POST"
                      id="custom_order_form" data-success-message="{{ translate('send_successfully') }}">

                    @csrf


                    {{-- Name --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter your name"
                            value="{{ old('name') }}"
                            required
                        >

                    </div>


                    {{-- Phone --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Phone <span class="text-danger">*</span>
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            placeholder="Enter your phone number"
                            value="{{ old('phone') }}"
                            required
                        >

                    </div>


                    {{-- City --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            City <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            placeholder="Enter your city"
                            value="{{ old('city') }}"
                            required
                        >

                    </div>


                    {{-- Address --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Address <span class="text-danger">*</span>
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Enter your full address"
                            required
                        >{{ old('address') }}</textarea>

                    </div>


                    {{-- Message --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Message
                        </label>

                        <textarea
                            name="message"
                            class="form-control min-height-100px max-height-200px"
                            rows="4"
                            placeholder="Write your message or special requirements..."
                        >{{ old('message') }}</textarea>

                    </div>


                    {{-- Submit --}}
                    <div class="d-flex justify-content-end mt-3 gap-3 align-items-center">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary text-capitalize">
                            Submit Order
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>