@extends('frontend.layouts.app')
@section('title', 'Partners')
@section('content')
    <main>
        <section>
            <div class="banner_bg">
                <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold"
                    style="background: linear-gradient(181deg, #05162a, #000000a1)">
                    Our collaboration Partners
                </h1>
            </div>
        </section>

        <section class="my-16">
            <div class="flex justify-center items-center gap-3 flex-wrap max-w-7xl w-11/12 mx-auto">
                @foreach ($partners as $partner)
                    <div
                        class="p-5 flex justify-center items-center py-8 w-[150px] sm:w-[300px] bg-gradient-to-tr from-[#CBEDEE] to-[#F3F2F3] clientImg__wrapper wow fadeInUp">
                        <a href="#">
                            <img src="{{ asset('home/partner/' . $partner->logo) }}" alt="partners"
                                class="max-w-[150px] w-[100px] sm:w-[130px] client__img" />
                        </a>
                    </div>
                @endforeach

            </div>
        </section>

        <!-- floating buttons -->
        <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


            <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?"
                class="scl_link whatsapp_link" target="_blank">
                <img src="./assets/images/whatsapp.png" alt="" class="w-[45px]" />
            </a>
            <a href="tg://resolve?domain=spinnertechbd" target="_blank">
                <img src="./assets/images/telegram.png" alt="" class="w-[45px]" />
            </a>
            <a href="https://m.me/spinnertechlimited" target="_blank">
                <img src="./assets/images/messenger.png" alt="" class="w-[45px]" />
            </a>
        </div>
    </main>
@endsection
