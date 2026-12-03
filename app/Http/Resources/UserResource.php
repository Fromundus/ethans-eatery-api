<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'username' => $this->username,
            // 'email' => $this->email,
            // 'password' => $this->password,
            // 'email_verified_at' => $this->email_verified_at,
            // 'provider' => $this->provider,
            // 'provider_id' => $this->provider_id,
            'avatar' => $this->avatar,
            'employeeid' => $this->employeeid,
            "roles" => $this->getRoleNames(),
            "permissions" => $this->getAllPermissions()->pluck('name'),
            "employee" => $this->employee ?? null,
            "status" => $this->status ?? "inactive",
        ];
    }
}
