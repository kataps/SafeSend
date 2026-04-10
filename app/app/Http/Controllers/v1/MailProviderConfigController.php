<?php

declare(strict_types=1);

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\v1\MailProviderConfig\UpdateMailProviderConfigRequest;
use App\Models\MailProviderConfig;

class MailProviderConfigController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $configs = MailProviderConfig::where('user_id', $user->id)->get();

        return response()->json($configs);
    }

    public function store(UpdateMailProviderConfigRequest $request)
    {
        $user = $request->user();

        MailProviderConfig::create([
            'user_id' => $user->id,
            'label' => $request->label,
            'provider' => $request->provider,
            'host' => $request->host,
            'port' => $request->port,
            'username' => $request->username,
            'password' => $request->password,
            'encryption' => $request->encryption,
            'api_key' => $request->api_key,
            'api_secret' => $request->api_secret,
            'domain' => $request->domain,
            'region' => $request->region,
            'from_email' => $request->from_email,
            'from_name' => $request->from_name,
            'reply_to' => $request->reply_to,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json(['message' => 'Mail provider configuration created successfully.'], 201);
    }

    public function show(MailProviderConfig $mailProviderConfig)
    {
        return response()->json($mailProviderConfig);
    }

    public function update(UpdateMailProviderConfigRequest $request, MailProviderConfig $mailProviderConfig)
    {
        // assert config belongs to user
        if ($mailProviderConfig->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $mailProviderConfig->update($request->validated());

        return response()->json(['message' => 'Mail provider configuration updated successfully.']);
    }

    public function delete(MailProviderConfig $mailProviderConfig)
    {
        // assert config belongs to user
        if ($mailProviderConfig->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $mailProviderConfig->delete();

        return response()->json(['message' => 'Mail provider configuration deleted successfully.']);
    }
}
