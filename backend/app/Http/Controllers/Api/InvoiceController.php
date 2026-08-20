<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateInvoiceAction;
use App\Actions\UpdateInvoiceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Repositories\InvoiceRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

final class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoices,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return InvoiceResource::collection($this->invoices->all());
    }

    public function store(
        CreateInvoiceRequest $request,
        CreateInvoiceAction $action,
    ): JsonResponse {
        return (new InvoiceResource($action->execute($request->toDto())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $invoice): InvoiceResource
    {
        return new InvoiceResource($this->invoices->findOrFail($invoice));
    }

    public function update(
        UpdateInvoiceRequest $request,
        int $invoice,
        UpdateInvoiceAction $action,
    ): InvoiceResource {
        return new InvoiceResource($action->execute($invoice, $request->toDto()));
    }
}
