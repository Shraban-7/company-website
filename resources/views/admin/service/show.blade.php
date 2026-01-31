<div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}Label"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $modalId }}Label">{{ $service->title }}</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                {{-- <div class="row">
                    <div class="col-sm-2">Title</div>
                    <div class="col-sm-9">{{ $service->title }}</div>
                </div> --}}

                <div class="row">
                    <div class="col-sm-6">
                        <div for="" class="divl-2">Short Description: </div>
                        <div>{{ $service->short_description }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div for="" class="pl-2">Description: </div>
                        <div>{{ $service->description }}</div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-sm-6">
                        <label for="" class="pl-3">Banner</label>
                        <img src="{{ asset('storage/service/banner/' . $service->banner) }}" alt=""
                            width="100px" height="100px">
                    </div>
                    <div class="col-sm-6">
                        <label for="" class="pl-3">Icon</label>
                        <img src="{{ asset('storage/service/icon/' . $service->icon) }}" alt="" width="100px"
                            height="100px">
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <label>Subervice: </label>

                        <div>
                            <?php $subServiceIds = json_decode($service->subServices) ?? []; ?>
                            @foreach ($subServices as $subService)
                                @if (!empty($subServiceIds) && in_array($subService->id, $subServiceIds))
                                    <p> {{ $subService->title }}</p><br>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <label for="">Budget</label>
                        <div>
                            <?php $budgetIds = json_decode($service->budgets, true) ?? []; ?>
                            @foreach ($budgets as $budget)
                                @if (in_array($budget->id, $budgetIds))
                                    <label class="mr-5" for="budget{{ $budget->id }}">{{ $budget->title }}
                                    </label>
                                    <label for="budget{{ $budget->id }}">{{ $budget->range_from }}Tk.</label>
                                    <label for="" class="mx-3">-</label>
                                    <label for="budget{{ $budget->id }}">{{ $budget->range_to }}Tk.</label>
                                @endif
                                <br>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row">
                    <label for="" class="col-sm-2">
                        <label for="" class="row ">Technologies</label>
                    </label>
                    <div class="col-sm-9 overflow-auto"
                        style="height:250px; box-shadow: inset 0 0 13px -4px #5c5c5c; border-radius:5px">

                        @php
                            $technologyIds = json_decode($service->selectedTechnologies, true) ?? [];
                        @endphp
                        @foreach ($technologies as $attributes)
                            <div class="row">
                                <div class="col-sm-3 align d-flex justify-content-center align-items-center">
                                    <h6 class="text-center">{{ $attributes->title }}</h6>
                                </div>
                                <div class="col-sm-9">
                                    <div class="row">
                                        @foreach ($attributes->images as $attribute)
                                            @if (in_array($attribute->id, $technologyIds[$attributes->id]))
                                                <div class="col-sm-2 mt-1 mr-2">
                                                    <label><img
                                                            src="{{ asset('storage/common/technology/' . $attribute->image_path) }}"
                                                            alt="" height="50px" width="50px"></label>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <hr class="m-0" style="border-top:1px solid black">
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
