@php($s = $settings)
@php($plans = $data['plans'] ?? collect())
<section class="hb-pricing">
    <style>
        .hb-pricing { padding: 72px 24px; background: hsl(var(--color-background-secondary, 43 23% 94%)); }
        .hb-pricing-inner { max-width: 1080px; margin: 0 auto; }
        .hb-pricing-head { text-align: center; margin-bottom: 40px; }
        .hb-pricing-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-pricing-head p { margin: 12px auto 0; max-width: 560px; font-size: 15.5px; line-height: 1.6; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-plans { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
        .hb-plan {
            padding: 24px; border-radius: 14px; background: hsl(var(--color-card, 0 0% 100%));
            border: 1px solid hsl(var(--color-neutral, 36 9% 90%));
        }
        .hb-plan-type {
            display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600;
            letter-spacing: .04em; text-transform: uppercase;
            background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 10%, transparent);
            color: hsl(var(--color-primary, 224 76% 48%));
        }
        .hb-plan-name { margin-top: 12px; font-size: 17px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-plan-price { margin-top: 10px; font-size: 28px; font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-plan-period { font-size: 14px; font-weight: 500; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-plan-fee { margin-top: 6px; font-size: 13px; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-plan-empty { margin-top: 10px; font-size: 14px; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-pricing-empty { text-align: center; padding: 36px; border: 1px dashed hsl(var(--color-neutral, 36 9% 90%)); border-radius: 14px; color: hsl(var(--color-muted, 218 4% 45%)); font-size: 14.5px; background: hsl(var(--color-card, 0 0% 100%)); }
    </style>
    <div class="hb-pricing-inner">
        <div class="hb-pricing-head">
            <h2>{{ $s['heading'] ?? 'Plans & pricing' }}</h2>
            @if (!empty($s['subheading']))
                <p>{{ $s['subheading'] }}</p>
            @endif
        </div>
        @if ($plans->count() > 0)
            <div class="hb-plans">
                @foreach ($plans as $plan)
                    <div class="hb-plan">
                        <span class="hb-plan-type">{{ $plan->type }}</span>
                        <div class="hb-plan-name">{{ $plan->name ?: 'Plan' }}</div>
                        @if ($plan->prices->count() > 0)
                            @foreach ($plan->prices as $price)
                                <div class="hb-plan-price">
                                    {{ number_format((float) $price->price, 2) }} <span style="font-size:15px;">{{ $price->currency_code }}</span>
                                    @if ($plan->type === 'recurring' && $plan->billing_period)
                                        <span class="hb-plan-period">/ {{ $plan->billing_period }} {{ Str::plural($plan->billing_unit, $plan->billing_period) }}</span>
                                    @endif
                                </div>
                                @if ((float) $price->setup_fee > 0)
                                    <div class="hb-plan-fee">+ {{ number_format((float) $price->setup_fee, 2) }} {{ $price->currency_code }} setup</div>
                                @endif
                            @endforeach
                        @else
                            <div class="hb-plan-empty">Pricing not published yet.</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="hb-pricing-empty">No plans published yet — prices shown here come straight from your product catalog.</div>
        @endif
    </div>
</section>