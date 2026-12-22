# Genel Proje Dosya yapısı

## Controllers

**_AdminController.php_**

```php
class AdminController extends Controller
{
    public function companies()
    {
        return inertia("Admin/Companies");
    }
}
```

> Chat-gpt burada henüz bir şey yapmadık teknik olarak


**_DashboardController_**

```php
class DashboardController extends Controller
{
    public function index()
    {
        return inertia("Dashboard");
    }
}
```

**_DemandController.php_**

```php
class DemandController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly DemandService $demandService
    ) {}
    public function index(Request $request):Response
    {
        $company = $request->user()->company;
        return inertia("Demands/Index",[
            'demands'=>$this->demandService->getForCompany($company)
        ]);
    }

    public function create(Request $request): Response
    {
        $company = $request->user()->company;

        return inertia('Demands/Create', [
            'products' => $this->demandService->getAvailableProducts(),
        ]);
    }


    public function store(StoreDemandRequest $request) {
        $company = $request->user()->company;

        $demand = $this->demandService->create(
            $company,
            $request->validated()
        );

        return redirect()
            ->route('demands.show', $demand)
            ->with('success', 'Talep başarıyla oluşturuldu.');
    }
    public function show(Request $request,Demand $demand): Response
    {
        $this->authorize("view",$demand);
        $demand->load([
            'product',
            'offers',
        ]);
        return inertia('Demands/Show', [
            'demand' => $demand,
            'canOffer' =>
                $request->user()->company_id !== $demand->company_id,
        ]);
    }
}
```

**_OfferController.php_**

```php
class OfferController extends Controller
{
    use AuthorizesRequests;
    public function __construct(private readonly OfferService $offerService) {}
    public function index(Request $request)
    {
        $company = $request->user()->company;

        return inertia('Offers/Index', [
            'offers' => $this->offerService
                ->getForCompany($company),
        ]);
    }
    public function store(StoreOfferRequest $request, Demand $demand) {
        $this->authorize('create', [
            Offer::class,
            $demand,
        ]);

        $company = $request->user()->company;

        $this->offerService->create(
            $company,
            $demand,
            $request->validated()
        );

        return redirect()
            ->route('demands.show', $demand)
            ->with('success', 'Teklifiniz başarıyla oluşturuldu.');
    }
    public function accept(Offer $offer)
    {
        $this->authorize('accept', $offer);

        $this->offerService->accept($offer);

        return back()
            ->with('success', 'Teklif kabul edildi.');
    }

    public function reject(Offer $offer)
    {
        $this->authorize('reject', $offer);

        $this->offerService->reject($offer);

        return back()
            ->with('success', 'Teklif reddedildi.');
    }
}
```

**_OrderController_**

```php
class OrderController extends Controller
{
    public function index()
    {
        return inertia("Orders/Index");
    }
}
```

## Services

**_DemandService.php_**

```php
class DemandService
{
    public function getForCompany(Company $company): Collection
    {
        return Demand::query()
            ->with([
                'product.category',
            ])
            ->where('company_id', $company->id)
            ->latest()
            ->get();
    }
    public function getAvailableProducts()
    {
        return Product::query()
            ->with('category')
            ->orderBy('name')
            ->get();
    }
    public function create(Company $company, array   $data): Demand
    {
        return $company->demands()->create([
            ...$data,
            'status' => 'open',
        ]);
    }
}
```

**_OfferService.php_**

```php
class OfferService
{
    public function getForCompany(Company $company): Collection
    {
        return Offer::query()
            ->with([
                'demand.product',
                'company',
            ])
            ->where(function ($query) use ($company) {
                $query
                    ->where('company_id', $company->id)
                    ->orWhereHas(
                        'demand',
                        fn($query) => $query->where(
                            'company_id',
                            $company->id
                        )
                    );
            })
            ->latest()
            ->get();
    }

    public function create(Company $company, Demand  $demand, array   $data): Offer
    {
        return DB::transaction(function () use (
            $company,
            $demand,
            $data
        ) {
            return $demand->offers()->create([
                'company_id' => auth()->user()->company_id,
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'status' => 'open',
                'expires_at' => now()->addDay(),
            ]);
        });
    }

    /**
     * @throws Throwable
     */
    public function accept(Offer $offer): Offer
    {
        return DB::transaction(function () use ($offer) {
            $offer->update([
                'status' => 'accepted',
            ]);

            return $offer->fresh();
        });
    }

    public function reject(Offer $offer): Offer
    {
        $offer->update([
            'status' => 'rejected',
        ]);

        return $offer->fresh();
    }
}
```

**_ReservationService.php

```php
class ReservationService
{
    public function create(User $user, Offer $offer, array $data): Reservation {
        return DB::transaction(function () use ($user, $offer, $data) {
            return Reservation::create([
                'offer_id' => $offer->id,
                'demand_id' => $offer->demand_id,

                'buyer_company_id' => $offer->demand->company_id,
                'seller_company_id' => $offer->company_id,

                'quantity' => $data['quantity'],
                'unit_price' => $offer->unit_price,

                'reserved_at' => now(),
                'expires_at' => now()->addMinutes(30),

                'status' => 'active',
            ]);
        });
    }
}
```

## Policies

**_CompanyPolicy.php_**

```php
class CompanyPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Company $company): bool
    {
        return $user->company_id === $company->id;
    }
    
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Company $company): bool
    {
        return $user->company_id === $company->id;
    }

}
```

**_DemandPolicy.php_**

```php
class DemandPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Demand $demand): bool
    {
        return $user->company_id === $demand->company_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Demand $demand): bool
    {
        return $user->company_id === $demand->company_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Demand $demand): bool
    {
        return $user->company_id === $demand->company_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Demand $demand): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Demand $demand): bool
    {
        return false;
    }
}
```

**_ListingPolicy.php_**

```php
class ListingPolicy
{
    public function view(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->company_id === $listing->company_id;
    }
}
```

**_OfferPolicy.php_**

```php
class OfferPolicy
{
    public function view(User $user, Offer $offer): bool
    {
        $companyId = $user->company_id;

        return $offer->company_id === $companyId
            || $offer->demand->company_id === $companyId;
    }

    public function create(User $user, Demand $demand): bool {
        if ($user->company_id === null) {
            return false;
        }
        // Kendi talebine teklif veremez.
        if ($user->company_id === $demand->company_id) {
            return false;
        }
        // Kapalı talebe teklif verilemez.
        if ($demand->status !== 'open') {
            return false;
        }
        // Süresi geçmiş talebe teklif verilemez.
        if ($demand->expires_at->isPast()) {
            return false;
        }
        return true;
    }

    public function accept(User $user, Offer $offer): bool {
        return $user->company_id === $offer->demand->company_id
            && $offer->status === 'open'
            && $offer->demand->status ==='open';
    }

    public function reject(User $user, Offer $offer): bool {
        return $user->company_id === $offer->demand->company_id
            && $offer->status === 'open'
            && $offer->demand->status === 'open';
    }

    public function update(User $user, Offer $offer): bool
    {
        return $offer->company_id === $user->company_id;
    }
}
```

**_OrderPolicy.php_**

```php
class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->company_id === $order->buyer_company_id
            || $user->company_id === $order->seller_company_id;
    }
}
```

**_ReservationPolicy.php_**

```php
class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): bool
    {
        return $user->company_id === $reservation->buyer_company_id
            || $user->company_id === $reservation->seller_company_id;
    }

    public function create(User $user): bool
    {
        return $user->company_id !== null;
    }
}
```

## Models

> Controller dosyalarının sonuna CompanyController ekliyoruz ama CompanyModel yerine Company i direk kullanıyoruz 
> standartların sebeplerini merak ediyorum açıkcası

**_ActivityLog.php_**

```php
class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'action',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
```

**_Company.php_**

```php
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'tax_number',
        'tax_office',
        'phone',
        'email',
        'address',
        'status',
        'approved_at',
        'approved_by',
        'suspended_at',
        'banned_at',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'suspended_at' => 'datetime',
            'banned_at' => 'datetime',
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CompanyDocument::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function buyerReservations(): HasMany
    {
        return $this->hasMany(
            Reservation::class,
            'buyer_company_id'
        );
    }

    public function sellerReservations(): HasMany
    {
        return $this->hasMany(
            Reservation::class,
            'seller_company_id'
        );
    }

    public function buyerOrders(): HasMany
    {
        return $this->hasMany(
            Order::class,
            'buyer_company_id'
        );
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(
            Order::class,
            'seller_company_id'
        );
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(Sanction::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
```

**_CompanyDocument.php_**

```php
class CompanyDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'type',
        'file_path',
        'original_name',
        'status',
        'reviewed_at',
        'reviewed_by',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
```

**_Demand.php_**

```php
class Demand extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'product_id',
        'quantity',
        'unit_price',
        'expires_at',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
```

**_Listing.php_**

```php
class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'product_id',
        'quantity',
        'unit_price',
        'available_from',
        'available_until',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'available_from' => 'datetime',
            'available_until' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
```

**_Offer.php_**

```php
class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'demand_id',
        'company_id',
        'quantity',
        'unit_price',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OfferStatusHistory::class);
    }

    public function reservation(): HasOne
    {
        return $this->hasOne(Reservation::class);
    }
}
```

**_OfferStatusHistory.php_**

```php
class OfferStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'from_status',
        'to_status',
        'changed_by',
        'reason',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
```

**_Order.php_**

```php
class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'buyer_company_id',
        'seller_company_id',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function buyerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'buyer_company_id'
        );
    }

    public function sellerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'seller_company_id'
        );
    }
}
```

**_Product.php_**

```php
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_category_id',
        'name',
        'code',
        'unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ProductCategory::class,
            'product_category_id'
        );
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }
}
```

**_ProductCategory.php_**

```php
class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
```

**_Reservation.php_**

```php
class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'demand_id',
        'buyer_company_id',
        'seller_company_id',
        'quantity',
        'unit_price',
        'reserved_at',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }

    public function buyerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'buyer_company_id'
        );
    }

    public function sellerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'seller_company_id'
        );
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
```

**_Sanction.php_**

```php
class Sanction extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'admin_user_id',
        'type',
        'reason',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'admin_user_id'
        );
    }
}
```

**_Settings.php_**

```php
class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];
}
```

**_User.php_**

```php
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function approvedCompanies(): HasMany
    {
        return $this->hasMany(
            Company::class,
            'approved_by'
        );
    }

    public function reviewedCompanyDocuments(): HasMany
    {
        return $this->hasMany(
            CompanyDocument::class,
            'reviewed_by'
        );
    }

    public function offerStatusChanges(): HasMany
    {
        return $this->hasMany(
            OfferStatusHistory::class,
            'changed_by'
        );
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(
            Sanction::class,
            'admin_user_id'
        );
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
```

## Requests

**_ProfileUpdateRequest.php_**

```php
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
```

**_StoreDemandRequest.php_**

```php
        return [
            'product_id' => ['required', 'exists:products,id'],

            'quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'unit_price' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'expires_at' => [
                'required',
                'date',
                'after:now',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
```

**_StoreOfferRequest.php_**

```php
class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'quantity' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'unit_price' => [
                'required',
                'numeric',
                'min:0.01',
            ],
        ];
    }
}
```



### layouts - Inertia

**_UserLayout.tsx_**

```tsx
import React,{ReactNode} from "react"
import {Link, usePage} from "@inertiajs/react"
import "../../css/mvp.css"


export default function UserLayout({title,children}:{title:string,children:React.ReactNode}){
    // @ts-ignore
    const {url}=usePage();
    // @ts-ignore
    const {user_name}=usePage().props.auth.user;
    // @ts-ignore
    const {company_name}:{company_name:string}=usePage().props
    // @ts-ignore
    // @ts-ignore
    return (
        <div className={'app-shell'} >
            <aside className="sidebar">
                <div className="brand">
                    <div className="brand-mark">K</div>
                    <div>
                        <strong>Kuyumcu B2B</strong>
                        <span>{company_name}</span>
                    </div>
                </div>

                <nav className="nav">
                    <Link className={url ==="/" ? "active" : null}
                       href={route('dashboard')}>Dashboard</Link>
                    <Link className={url.includes("/talepler") ? "active" : null}
                       href={route('demands.index')}>Talepler</Link>

                    <Link className={url ==="/teklifler" ? "active" : null}
                       href={route('offers.index')}>Teklifler</Link>

                    <Link className={url==="/siparisler" ? "active" : null}
                       href={route('orders.index')}>Siparişler</Link>
                    <div className="nav-label">Yönetim</div>

                    <Link className={url==="/admin/firma-onaylari" ? "active" : null}
                       href={route('admin.companies')}>Firma Onayları</Link>
                </nav>

                <div className="sidebar-bottom">
                    <div className="company-mini">
                        <div className="avatar">{company_name.match(/[A-Z]/g).join('')}</div>
                        <div>
                            <strong>{company_name}</strong>
                            <span>Firma hesabı</span>
                        </div>
                    </div>
                    <Link href={route("logout")} className="logout">Çıkış yap</Link>
                </div>
            </aside>

            <main className="main">
                <header className="topbar">
                    <div>
                        <div className="eyebrow">B2B TİCARET</div>
                        <h1>{title}</h1>
                    </div>
                    <div className="topbar-actions">
                        {/*<button className="icon-btn" title="Bildirimler">●</button>*/}
                        <div className="user-chip">
                            <div className="avatar small">{company_name.match(/[A-Z]/g).join('')}</div>
                            <div>
                                <strong>{user_name}</strong>
                                <span>Firma Admini</span>
                            </div>
                        </div>
                    </div>
                </header>

                <section className="content">
                    {children}
                </section>
            </main>

        </div>
    )
}
```

## Pages - Inertia

**_Dashboard.tsx_**

```tsx
import { Head } from '@inertiajs/react';

import UserLayout from "@/Layouts/UserLayout.js";
import React from 'react';

export default function Dashboard() {
    return (
        <UserLayout title={"Dashboard"}>
            <Head title="Dashboard"/>

            <div className="hero">
                <div>
                    <span className="hero-kicker">BUGÜN</span>
                    <h2>İşlemlerini tek yerden yönet.</h2>
                    <p>Talepleri takip et, teklifleri karşılaştır ve ticari işlemlerini yönet.</p>
                </div>
                <a href="{{ route('demands.create') }}" className="btn btn-primary">+ Yeni Talep Oluştur</a>
            </div>

            <div className="stats-grid">
                <div className="stat-card"><span>Açık Talepler</span><strong>12</strong><small>3 yeni talep</small>
                </div>
                <div className="stat-card"><span>Bekleyen Teklifler</span><strong>8</strong><small>Son 24 saatte
                    4</small></div>
                <div className="stat-card"><span>Devam Eden Siparişler</span><strong>5</strong><small>Toplam 1.240.000
                    ₺</small></div>
                <div className="stat-card"><span>Tamamlanan</span><strong>28</strong><small>Bu ay</small></div>
            </div>

            <div className="two-col">
                <div className="panel">
                    <div className="panel-head">
                        <div>
                            <h3>Son Talepler</h3>
                            <p>Son oluşturduğun talepler</p>
                        </div>
                        <a href="{{ route('demands.index') }}" className="link">Tümünü gör →</a>
                    </div>
                    <div className="table-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th>Talep</th>
                                <th>Miktar</th>
                                <th>Durum</th>
                                <th>Tarih</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><strong>#TR-1042</strong><br/><span className="muted">Çeyrek Altın</span></td>
                                <td>100 adet</td>
                                <td>
                                    {/*<x-status type="success" text="Açık"/>*/}
                                </td>
                                <td>Bugün</td>
                            </tr>
                            <tr>
                                <td><strong>#TR-1041</strong><br/><span className="muted">Gram Altın</span></td>
                                <td>250 gr</td>
                                <td>
                                    {/*<x-status type="warning" text="Teklif bekliyor"/>*/}
                                </td>
                                <td>Dün</td>
                            </tr>
                            <tr>
                                <td><strong>#TR-1038</strong><br/><span className="muted">22 Ayar Bilezik</span></td>
                                <td>20 adet</td>
                                <td>
                                    {/*<x-status type="neutral" text="Kapalı"/>*/}
                                </td>
                                <td>05 Ağu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div className="panel">
                    <div className="panel-head">
                        <div>
                            <h3>Hızlı İşlemler</h3>
                            <p>Sık kullandığın işlemler</p>
                        </div>
                    </div>
                    <div className="quick-actions">
                        <a href="{{ route('demands.create') }}"><span>＋</span>
                            <div><strong>Yeni talep</strong><small>Ürün ve miktar belirt</small></div>
                        </a>
                        <a href="{{ route('offers.index') }}"><span>₺</span>
                            <div><strong>Teklifleri incele</strong><small>Bekleyen teklifleri gör</small></div>
                        </a>
                        <a href="{{ route('orders.index') }}"><span>↗</span>
                            <div><strong>Siparişleri takip et</strong><small>Aktif işlemleri görüntüle</small></div>
                        </a>
                    </div>
                </div>
            </div>
        </UserLayout>
    );
}
```



### Admin

**_Companies.tsx_**

```tsx
import UserLayout from "@/Layouts/UserLayout";
import React from "react";

export  default function Companies(){
    return(
        <UserLayout title={'Firma Onayları'}>
            <div className="page-actions"><p className="muted">Platforma katılmak isteyen firmaları incele ve
                onayla.</p></div>
            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Firma</th>
                        <th>Yetkili</th>
                        <th>Vergi No</th>
                        <th>Başvuru</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><strong>Gümüş Kuyum</strong><br/><span className="muted">İstanbul</span></td>
                        <td>Mehmet Demir</td>
                        <td>1234567890</td>
                        <td>Bugün</td>
                        <td>
                   
                        </td>
                        <td>
                            <button className="btn btn-primary btn-sm">İncele</button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Öz Altın</strong><br/><span className="muted">Ankara</span></td>
                        <td>Ali Yılmaz</td>
                        <td>9876543210</td>
                        <td>Dün</td>
                        <td>
                  
                        </td>
                        <td>
                            <button className="btn btn-primary btn-sm">İncele</button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </UserLayout>
    )
}
```

### Demands

**_Create.tsx_**

```tsx
import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import UserLayout from '@/Layouts/UserLayout';

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    category: Category;
}

interface Props {
    products: Product[];
}

export default function Create({ products }: Props): React.ReactElement {
    const { data, setData, post, processing, errors } = useForm({
        product_id: '',
        quantity: '',
        unit_price: '',
        expires_at: '',
        description: '',
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();

        post(route('demands.store'));
    };

    return (
        <UserLayout title="Yeni Talep">
            <Head title="Yeni Talep" />

            <div className="page-action">
                <div>
                    <h2>Yeni Talep</h2>

                    <p className="muted">
                        Satın almak istediğiniz ürün için talep oluşturun.
                    </p>
                </div>

                <Link
                    href={route('demands.index')}
                    className="btn"
                >
                    ← Taleplere Dön
                </Link>
            </div>

            <div className="panel">
                <form onSubmit={submit}>
                    <div className="form-group">
                        <label htmlFor="product_id">
                            Ürün
                        </label>

                        <select
                            id="product_id"
                            className="input"
                            value={data.product_id}
                            onChange={(e) =>
                                setData('product_id', e.target.value)
                            }
                        >
                            <option value="">
                                Ürün seçin
                            </option>

                            {products.map((product) => (
                                <option
                                    key={product.id}
                                    value={product.id}
                                >
                                    {product.name} -{' '}
                                    {product.category.name}
                                </option>
                            ))}
                        </select>

                        {errors.product_id && (
                            <div className="form-error">
                                {errors.product_id}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="quantity">
                            Miktar
                        </label>

                        <input
                            id="quantity"
                            type="number"
                            min="0"
                            step="0.01"
                            className="input"
                            value={data.quantity}
                            onChange={(e) =>
                                setData('quantity', e.target.value)
                            }
                        />

                        {errors.quantity && (
                            <div className="form-error">
                                {errors.quantity}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="unit_price">
                            Birim Fiyat
                        </label>

                        <input
                            id="unit_price"
                            type="number"
                            min="0"
                            step="0.01"
                            className="input"
                            value={data.unit_price}
                            onChange={(e) =>
                                setData('unit_price', e.target.value)
                            }
                        />

                        {errors.unit_price && (
                            <div className="form-error">
                                {errors.unit_price}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="expires_at">
                            Son Teklif Tarihi
                        </label>

                        <input
                            id="expires_at"
                            type="datetime-local"
                            className="input"
                            value={data.expires_at}
                            onChange={(e) =>
                                setData('expires_at', e.target.value)
                            }
                        />

                        {errors.expires_at && (
                            <div className="form-error">
                                {errors.expires_at}
                            </div>
                        )}
                    </div>

                    <div className="form-group">
                        <label htmlFor="description">
                            Açıklama
                        </label>

                        <textarea
                            id="description"
                            className="input"
                            rows={5}
                            value={data.description}
                            onChange={(e) =>
                                setData('description', e.target.value)
                            }
                        />

                        {errors.description && (
                            <div className="form-error">
                                {errors.description}
                            </div>
                        )}
                    </div>

                    <button
                        type="submit"
                        className="btn btn-primary"
                        disabled={processing}
                    >
                        {processing
                            ? 'Oluşturuluyor...'
                            : 'Talep Oluştur'}
                    </button>
                </form>
            </div>
        </UserLayout>
    );
}

```

**_Index.tsx_**

```tsx
import React from "react";
import UserLayout from "@/Layouts/UserLayout";
import {Head,Link} from "@inertiajs/react";

interface ProductCategory {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    category: ProductCategory;
}

interface Demand {
    id: number;
    quantity: number;
    unit_price: number;
    expires_at: string;
    description: string | null;
    status: string;
    product: Product;
}

interface Props {
    demands: Demand[];
}

export default function Index({ demands }: Props): React.ReactElement {
    return (
        <UserLayout title="Talepler">
            <div className="page-action">
                <div>
                    <p className="muted">
                        Alım taleplerini yönet ve gelen teklifleri incele
                    </p>
                </div>

                <Link
                    href={route('demands.create')}
                    className="btn btn-primary"
                >
                    + Yeni Talep
                </Link>
            </div>

            <div className="filters">
                <input
                    className="input"
                    placeholder="Talep no veya ürün ara..."
                />

                <select className="input">
                    <option value="">Tüm durumlar</option>
                    <option value="open">Açık</option>
                    <option value="pending">Teklif bekliyor</option>
                    <option value="closed">Kapalı</option>
                </select>
            </div>

            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Talep</th>
                        <th>Ürün</th>
                        <th>Miktar</th>
                        <th>Teklif</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    {demands.map((demand) => (
                        <tr key={demand.id}>
                            <td>
                                <strong>
                                    #TR-{demand.id}
                                </strong>
                                <br />

                                <span className="muted">
                                        {new Date(
                                            demand.expires_at
                                        ).toLocaleDateString('tr-TR')}
                                    </span>
                            </td>

                            <td>
                                <strong>
                                    {demand.product.name}
                                </strong>
                                <br />

                                <span className="muted">
                                        {demand.product.category.name}
                                    </span>
                            </td>

                            <td>
                                {demand.quantity}
                            </td>

                            <td>
                                {demand.unit_price
                                    ? demand.unit_price.toLocaleString(
                                        'tr-TR',
                                        {
                                            style: 'currency',
                                            currency: 'TRY',
                                        }
                                    )
                                    : '-'}
                            </td>

                            <td>
                                    <span
                                        className={`status status-${demand.status}`}
                                    >
                                        {demand.status}
                                    </span>
                            </td>

                            <td>
                                <Link
                                    href={route(
                                        'demands.show',
                                        demand.id
                                    )}
                                    className="btn"
                                >
                                    Görüntüle
                                </Link>
                            </td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </UserLayout>
    );
}

```

**_Show.tsx_**

```tsx
import React from 'react'
import UserLayout from "@/Layouts/UserLayout";
import {useForm, usePage} from '@inertiajs/react';

interface Demand {
    company_id: number | null;
    id: number;
    quantity: number;
    // @ts-ignore
    unit_price?: number;
    description: string;
    status: string;
    expires_at: string;
    created_at: string;

    product: {
        id: number;
        name: string;
        unit: string;
    };

    company: {
        id: number;
        name: string;
    };

    offers: Offer[];
}

interface Offer {
    id: number;
    quantity: number;
    unit_price: number;
    status: string;
    expires_at: string;

    company: {
        id: number;
        name: string;
    };
}

interface Props {
    demand: Demand;
}

interface AuthUser {
    id: number;
    company_id: number | null;
}

interface PageProps {
    auth: {
        user: AuthUser | null;
    };
}

export default function Show({demand}: Props) {
    // @ts-ignore
    const {auth} = usePage<PageProps>().props;

    // @ts-ignore
    const authCompanyId = usePage<PageProps>().props.company_id;
    console.log(authCompanyId,demand.company_id);
    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        quantity: '',
        unit_price: '',
    });
    const submitOffer = (event: React.FormEvent) => {
        event.preventDefault();

        post(route('offers.store', {
            demand: demand.id,
        }));
    };
    return (
        <UserLayout title={'Talep #TR-1042'}>
            <div className="page-actions">
                <div><p className="muted">09 Ağustos 2026 tarihinde oluşturuldu</p></div>
            </div>

            <div className="two-col">
                <div className="panel">
                    <div className="panel-head">
                        <div><h3>Talep Detayı</h3></div>
                    </div>
                    <div className="detail-list">
                        <div><span>Ürün</span><strong>Çeyrek Altın</strong></div>
                        <div><span>Miktar</span><strong>100 adet</strong></div>
                        <div><span>Son teklif tarihi</span><strong>10 Ağustos 2026 · 18:00</strong></div>
                        <div><span>Firma</span><strong className="blurred">Talep sahibi firma</strong></div>
                    </div>
                    <div className="description"><span>Açıklama</span><p>100 adet çeyrek altın için uygun fiyatlı
                        tekliflerinizi bekliyoruz.</p></div>
                </div>

                <div className="panel">
                    <div className="panel-head">
                        <div><h3>Gelen Teklifler</h3><p>4 firma teklif verdi</p></div>
                    </div>
                    {demand.offers.map((offer) => (
                        <div key={offer.id} className="offer-card">
                            <div>
                                <strong>ANONİM FİRMA</strong>

                                <div className="muted">
                                    {offer.quantity} adet ·{' '}
                                    {Number(offer.unit_price).toLocaleString('tr-TR')} ₺
                                </div>
                            </div>
                            <span className={`status status-${offer.status}`}>{offer.status}</span>
                        </div>
                    ))}

                </div>
            </div>

            {demand.company_id !== authCompanyId && (
                <div className={'panel'}>
                    <form onSubmit={submitOffer}>
                        <div className="form-group">
                            <label htmlFor="quantity">
                                Teklif Miktarı
                            </label>

                            <input
                                id="quantity"
                                type="number"
                                min="0"
                                step="0.01"
                                className="input"
                                value={data.quantity}
                                onChange={(e) =>
                                    setData('quantity', e.target.value)
                                }
                            />

                            {errors.quantity && (
                                <div className="form-error">
                                    {errors.quantity}
                                </div>
                            )}
                        </div>

                        <div className="form-group">
                            <label htmlFor="unit_price">
                                Birim Fiyat
                            </label>

                            <input
                                id="unit_price"
                                type="number"
                                min="0"
                                step="0.01"
                                className="input"
                                value={data.unit_price}
                                onChange={(e) =>
                                    setData('unit_price', e.target.value)
                                }
                            />

                            {errors.unit_price && (
                                <div className="form-error">
                                    {errors.unit_price}
                                </div>
                            )}
                        </div>

                        <button
                            type="submit"
                            className="btn btn-primary"
                            disabled={processing}
                        >
                            {processing
                                ? 'Gönderiliyor...'
                                : 'Teklif Ver'}
                        </button>
                    </form>
                </div>
            )}
        </UserLayout>
    )
}

```

### Offers

**_Index.tsx_**

```tsx
import React from 'react';
import UserLayout from '@/Layouts/UserLayout';

interface Product {
    id: number;
    name: string;
}

interface Demand {
    id: number;
    product: Product;
    expires_at: string;
}

interface Offer {
    id: number;
    quantity: number;
    unit_price: number;
    status: string;
    expires_at: string;
    company_id: number;
    demand: Demand;
}

interface Props {
    offers: Offer[];
}

export default function Index({ offers }: Props): React.ReactElement {
    return (
        <UserLayout title="Teklifler">

            <div className="page-actions">
                <p className="muted">
                    Aldığın ve verdiğin teklifleri takip et.
                </p>
            </div>

            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Talep</th>
                        <th>Firma</th>
                        <th>Teklif</th>
                        <th>Geçerlilik</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    {offers.map((offer) => (
                        <tr key={offer.id}>

                            <td>
                                <strong>
                                    #TR-{offer.demand.id}
                                </strong>

                                <br />

                                <span className="muted">
                                        {offer.demand.product.name}
                                    </span>
                            </td>

                            <td className="blurred">
                                Anonim Firma
                            </td>

                            <td>
                                {offer.quantity} ×{' '}
                                {offer.unit_price.toLocaleString(
                                    'tr-TR',
                                    {
                                        style: 'currency',
                                        currency: 'TRY',
                                    }
                                )}
                            </td>

                            <td>
                                {new Date(
                                    offer.expires_at
                                ).toLocaleDateString('tr-TR')}
                            </td>

                            <td>
                                    <span
                                        className={`status status-${offer.status}`}
                                    >
                                        {offer.status}
                                    </span>
                            </td>

                            <td>
                                <button
                                    className="btn btn-secondary btn-sm"
                                >
                                    Detay
                                </button>
                            </td>

                        </tr>
                    ))}

                    {offers.length === 0 && (
                        <tr>
                            <td colSpan={6}>
                                    <span className="muted">
                                        Henüz teklif bulunmuyor.
                                    </span>
                            </td>
                        </tr>
                    )}
                    </tbody>
                </table>
            </div>

        </UserLayout>
    );
}

```

### Orders

**_Index.tsx_**

```tsx

import React from 'react';
import UserLayout from "@/Layouts/UserLayout";
export default function Index() {
    return (
        <UserLayout title={'Orders'}>
            <div className="stats-grid compact">
                <div className="stat-card"><span>Aktif</span><strong>5</strong></div>
                <div className="stat-card"><span>Ödeme Bekliyor</span><strong>2</strong></div>
                <div className="stat-card"><span>Tamamlanan</span><strong>28</strong></div>
            </div>
            <div className="panel">
                <table>
                    <thead>
                    <tr>
                        <th>Sipariş</th>
                        <th>Alıcı</th>
                        <th>Satıcı</th>
                        <th>Tutar</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><strong>#SIP-2051</strong><br/><span className="muted">09 Ağustos</span></td>
                        <td>Altın Kuyumculuk</td>
                        <td>Gümüş Kuyum</td>
                        <td><strong>815.000 ₺</strong></td>
                        <td>
                            {/*<x-status type="warning" text="Ödeme bekliyor"/>*/}
                        </td>
                        <td>
                            <button className="btn btn-secondary btn-sm">Detay</button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#SIP-2048</strong><br/><span className="muted">08 Ağustos</span></td>
                        <td>Altın Kuyumculuk</td>
                        <td>Anonim Firma</td>
                        <td><strong>438.000 ₺</strong></td>
                        <td>
                            {/*<x-status type="success" text="Devam ediyor"/>*/}
                        </td>
                        <td>
                            <button className="btn btn-secondary btn-sm">Detay</button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

        </UserLayout>
    )
}

```

### Route

```php
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class,"index"])->name('dashboard');

;
Route::middleware(['auth'])->group(function () {
    Route::get('/demands', [DemandController::class, 'index'])
        ->name('demands.index');

    Route::get('/demands/create', [DemandController::class, 'create'])
        ->name('demands.create');

    Route::post('/demands', [DemandController::class, 'store'])
        ->name('demands.store');

    Route::get('/demands/{demand}', [DemandController::class, 'show'])
        ->name('demands.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/offers', [OfferController::class, 'index'])
        ->name('offers.index');

    Route::post('/demands/{demand}/offers', [OfferController::class, 'store'])
        ->name('offers.store');

    Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])
        ->name('offers.accept');

    Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])
        ->name('offers.reject');
});


Route::get('/talepler/{id}', [DemandController::class,"show"])->name('demands.show');

Route::get('/teklifler', [OfferController::class,"index"])->name('offers.index');
Route::get('/siparisler', [OrderController::class,"index"])->name('orders.index');

Route::get('/admin/firma-onaylari', [AdminController::class,"companies"])->name('admin.companies');
Route::get('/logout', function (Request $request){
    // Log the user out of the application
    Auth::logout();
})->name('logout');


require __DIR__.'/auth.php';

```


#### HandleInertaRequests::Share

```php
    public function share(Request $request): array
    {
        $company=$request->user()?->company;
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user()
                    ? [
                        'id' => $request->user()->id,
                        'user_name'=>$request->user()->name,
                    ] : null,


            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'company_id' => $company?->id,
            'company_name'=> $company?->name
        ];
    }
```
