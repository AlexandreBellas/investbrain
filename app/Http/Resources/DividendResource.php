<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class DividendResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * Received-dividend rows from the list endpoint carry portfolio totals.
     * A stored dividend row carries the id used by create, show, and update.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $date = $this->date instanceof \DateTimeInterface
            ? $this->date->format('Y-m-d')
            : Carbon::parse((string) $this->date)->toDateString();

        if ($this->portfolio_id !== null) {
            return [
                'portfolio_id' => $this->portfolio_id,
                'symbol' => $this->symbol,
                'date' => $date,
                'currency' => $this->market_data?->currency,
                'dividend_amount' => $this->dividend_amount,
                'shares_owned' => $this->shares_owned,
                'total_received' => $this->total_received,
            ];
        }

        return [
            'id' => $this->id,
            'symbol' => $this->symbol,
            'date' => $date,
            'dividend_amount' => $this->dividend_amount,
            'dividend_amount_base' => $this->dividend_amount_base,
            'source' => $this->source,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
