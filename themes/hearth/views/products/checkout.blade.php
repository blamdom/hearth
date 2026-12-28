{{-- Hearth storefront: checkout/configure page. Livewire wiring identical to default (plan_id, configOptions.*, checkoutConfig.*, checkout action). --}}
<div class="ck">
    <div class="wrap ck-grid">
        <div class="ck-main">
            <h1>{{ $product->name }}</h1>
            <div class="ck-intro">
                @if ($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                @endif
                <div class="ck-intro-desc">
                    <article>{!! $product->description !!}</article>
                </div>
            </div>

            @if ($product->availablePlans()->count() > 1)
                <x-form.select wire:model.live="plan_id" name="plan_id" :label="__('general.select_plan')">
                    @foreach ($product->availablePlans() as $availablePlan)
                        <option value="{{ $availablePlan->id }}">
                            {{ $availablePlan->name }} -
                            {{ $availablePlan->price()->formatted->price }}
                            @if ($availablePlan->price()->has_setup_fee)
                                + {{ $availablePlan->price()->formatted->setup_fee }} {{ __('product.setup_fee') }}
                            @endif
                        </option>
                    @endforeach
                </x-form.select>
            @endif

            @foreach ($product->configOptions as $configOption)
                @php
                    $showPriceTag = $configOption->children->filter(fn ($value) => !$value->price(billing_period: $plan->billing_period, billing_unit: $plan->billing_unit)->is_free)->count() > 0;
                @endphp
                <x-form.configoption :config="$configOption" :name="'configOptions.' . $configOption->id" :showPriceTag="$showPriceTag" :plan="$plan">
                    @if ($configOption->type == 'select')
                        @foreach ($configOption->children as $configOptionValue)
                            <option value="{{ $configOptionValue->id }}">
                                {{ $configOptionValue->name }}
                                {{ ($showPriceTag && $configOptionValue->price(billing_period: $plan->billing_period, billing_unit: $plan->billing_unit)->available) ? ' - ' . $configOptionValue->price(billing_period: $plan->billing_period, billing_unit: $plan->billing_unit) : '' }}
                            </option>
                        @endforeach
                    @elseif($configOption->type == 'radio')
                        <div class="ck-radios">
                            @foreach ($configOption->children as $configOptionValue)
                                <label class="ck-radio">
                                    <input type="radio" id="{{ $configOptionValue->id }}" name="{{ $configOption->id }}"
                                        wire:model.live="configOptions.{{ $configOption->id }}"
                                        value="{{ $configOptionValue->id }}" />
                                    <span>
                                        {{ $configOptionValue->name }}
                                        {{ ($showPriceTag && $configOptionValue->price(billing_period: $plan->billing_period, billing_unit: $plan->billing_unit)->available) ? ' — ' . $configOptionValue->price(billing_period: $plan->billing_period, billing_unit: $plan->billing_unit) : '' }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </x-form.configoption>
            @endforeach

            @foreach ($this->getCheckoutConfig() as $configOption)
                @php $configOption = (object) $configOption; @endphp
                <x-form.configoption :config="$configOption" :name="'checkoutConfig.' . $configOption->name">
                    @if ($configOption->type == 'select')
                        @foreach ($configOption->options as $configOptionValue => $configOptionValueName)
                            <option value="{{ $configOptionValue }}">
                                {{ $configOptionValueName }}
                            </option>
                        @endforeach
                    @elseif($configOption->type == 'radio')
                        <div class="ck-radios">
                            @foreach ($configOption->options as $configOptionValue => $configOptionValueName)
                                <label class="ck-radio">
                                    <input type="radio" id="{{ $configOptionValue }}" name="{{ $configOption->name }}"
                                        wire:model.live="checkoutConfig.{{ $configOption->name }}"
                                        value="{{ $configOptionValue }}" />
                                    <span>{{ $configOptionValueName }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </x-form.configoption>
            @endforeach
        </div>

        <aside class="ck-summary">
            <h2>{{ __('product.order_summary') }}</h2>
            @if ($total->total_tax > 0)
                <div class="ck-line">
                    <h4>{{ __('invoices.subtotal') }}:</h4> <span>{{ $total->format($total->subtotal) }}</span>
                </div>
                <div class="ck-line">
                    <h4>{{ \App\Classes\Settings::tax()->name }} ({{ \App\Classes\Settings::tax()->rate }}%):</h4> <span>{{ $total->formatted->total_tax }}</span>
                </div>
            @endif
            <div class="ck-line ck-total">
                <h4>{{ __('product.total_today') }}:</h4> <span>{{ $total }}</span>
            </div>
            @if ($total->setup_fee > 0 && $plan->type == 'recurring')
                <div class="ck-line">
                    <h4>{{ __('product.then_after_x', ['time' => $plan->billing_period . ' ' . trans_choice(__('services.billing_cycles.' . $plan->billing_unit), $plan->billing_period)]) }}:</h4>
                    <span>{{ $total->format($total->price) }}</span>
                </div>
            @endif
            @if (($product->stock > 0 || !$product->stock) && $product->price()->available)
                <div class="ck-cta">
                    <x-button.primary wire:click="checkout" wire:loading.attr="disabled">
                        <x-loading target="checkout" />
                        <div wire:loading.remove wire:target="checkout">
                            {{ __('product.checkout') }}
                        </div>
                    </x-button.primary>
                </div>
            @endif
        </aside>
    </div>
</div>
