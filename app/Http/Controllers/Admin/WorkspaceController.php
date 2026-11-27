<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\View\Components\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class WorkspaceController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'workspace' => ['required', 'string', Rule::in(Admin::WORKSPACES)],
        ]);

        $user = $request->user();

        if (! Schema::hasColumn($user->getTable(), 'admin_workspace')) {
            return response()->json(['workspace' => $data['workspace'], 'stored' => false]);
        }

        $user->newQuery()->toBase()->where($user->getKeyName(), $user->getKey())->update(['admin_workspace' => $data['workspace']]);

        return response()->json(['workspace' => $data['workspace']]);
    }
}
