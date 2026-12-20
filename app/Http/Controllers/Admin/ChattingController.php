<?php

namespace App\Http\Controllers\Admin;


use App\Contracts\Repositories\ChattingRepositoryInterface;
use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\DeliveryManRepositoryInterface;
use App\Contracts\Repositories\ShopRepositoryInterface;
use App\Enums\ViewPaths\Admin\Chatting;
use App\Events\ChattingEvent;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\ChattingRequest;
use App\Services\ChattingService;
use App\Traits\PushNotificationTrait;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ChattingController extends BaseController
{
    use PushNotificationTrait;

    /**
     * @param ChattingRepositoryInterface $chattingRepo
     * @param ShopRepositoryInterface $shopRepo
     * @param ChattingService $chattingService
     * @param DeliveryManRepositoryInterface $deliveryManRepo
     * @param CustomerRepositoryInterface $customerRepo
     */
    public function __construct(
        private readonly ChattingRepositoryInterface    $chattingRepo,
        private readonly ShopRepositoryInterface        $shopRepo,
        private readonly ChattingService                $chattingService,
        private readonly DeliveryManRepositoryInterface $deliveryManRepo,
        private readonly CustomerRepositoryInterface    $customerRepo,
    )
    {
    }


    /**
     * @param Request|null $request
     * @param string|array|null $type
     * @return View|Collection|LengthAwarePaginator|callable|RedirectResponse|null
     */
    public function index(?Request $request, string|array $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {

        return $this->getListView(type: $type);
    }

    /**
     * @param string|array $type
     * @return View
     */
    public function getListView(string|array $type): View
    {
        $shop = $this->shopRepo->getFirstWhere(params: ['seller_id' => auth('seller')->id()]);
        $adminId = 0;
        if ($type == 'delivery-man') {
            $allChattingUsers = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => $adminId],
                whereNotNull: ['delivery_man_id', 'admin_id'],
                relations: ['deliveryMan'],
                dataLimit: 'all'
            )->unique('delivery_man_id');

            if (count($allChattingUsers) > 0) {
                $lastChatUser = $allChattingUsers[0]->deliveryMan;
                $this->chattingRepo->updateAllWhere(
                    params: ['admin_id' => $adminId, 'delivery_man_id' => $lastChatUser['id']],
                    data: ['seen_by_admin' => 1]
                );

                $deliveryMenUnreadMessagesQueryParams = [
                    'admin_id' => $adminId,
                    'usersColumn' => 'delivery_man_id',
                    'filteredByColumn' => 'seen_by_admin',
                    'notificationReceiver' => 'admin',
                ];

                $countUnreadMessages = $this->chattingRepo->countUnreadMessages(data: $deliveryMenUnreadMessagesQueryParams);

                $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                    orderBy: ['id' => 'DESC'],
                    filters: ['admin_id' => $adminId, 'delivery_man_id' => $lastChatUser->id],
                    whereNotNull: ['delivery_man_id', 'admin_id'],
                    relations: ['deliveryMan'],
                    dataLimit: 'all'
                );

                return view(Chatting::INDEX[VIEW], [
                    'userType' => $type,
                    'allChattingUsers' => $allChattingUsers,
                    'lastChatUser' => $lastChatUser,
                    'chattingMessages' => $chattingMessages,
                    'countUnreadMessages' => $countUnreadMessages
                ]);
            }
        } elseif ($type == 'customer') {
            // whereNotNull only requires admin_id here (not user_id) because guest
            // rows have user_id = NULL. orWhereNotNull requires at least one of
            // user_id / guest_id to be set, which also naturally excludes
            // delivery-man rows (which have BOTH user_id and guest_id null).
            $allChattingUsers = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => $adminId],
                whereNotNull: ['admin_id'],
                orWhereNotNull: ['user_id', 'guest_id'],
                relations: ['customer'],
                dataLimit: 'all'
            )->unique(fn ($chatting) => $chatting->user_id ?? $chatting->guest_id);

            if (count($allChattingUsers) > 0) {
                $lastChatRow = $allChattingUsers[0];
                $lastChatUser = $lastChatRow->user_id
                    ? $lastChatRow->customer
                    : $this->guestUserData(guestId: $lastChatRow->guest_id);

                if ($lastChatUser) {
                    $identityParams = $lastChatRow->user_id
                        ? ['admin_id' => $adminId, 'user_id' => $lastChatRow->user_id]
                        : ['admin_id' => $adminId, 'guest_id' => $lastChatRow->guest_id];

                    $this->chattingRepo->updateAllWhere(
                        params: $identityParams,
                        data: ['seen_by_admin' => 1]
                    );

                    $customersUnreadMessagesQueryParams = [
                        'admin_id' => $adminId,
                        'usersColumn' => 'user_id',
                        'filteredByColumn' => 'seen_by_admin',
                        'notificationReceiver' => 'admin',
                    ];
                    $countUnreadMessages = $this->chattingRepo->countUnreadMessages(data: $customersUnreadMessagesQueryParams);

                    $guestUnreadMessagesQueryParams = [
                        'admin_id' => $adminId,
                        'usersColumn' => 'guest_id',
                        'filteredByColumn' => 'seen_by_admin',
                        'notificationReceiver' => 'admin',
                    ];
                    $countUnreadMessages += $this->chattingRepo->countUnreadMessages(data: $guestUnreadMessagesQueryParams);

                    $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                        orderBy: ['id' => 'DESC'],
                        filters: $identityParams,
                        whereNotNull: [$lastChatRow->user_id ? 'user_id' : 'guest_id', 'admin_id'],
                        relations: $lastChatRow->user_id ? ['customer'] : [],
                        dataLimit: 'all'
                    );
                    return view(Chatting::INDEX[VIEW], [
                        'userType' => $type,
                        'allChattingUsers' => $allChattingUsers,
                        'lastChatUser' => $lastChatUser,
                        'chattingMessages' => $chattingMessages,
                        'countUnreadMessages' => $countUnreadMessages
                    ]);
                }
            }
        }
        return view(Chatting::INDEX[VIEW], compact('shop'));

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getMessageByUser(Request $request): JsonResponse
    {
        $adminId = 0;
        $data = [];
        if ($request->has(key: 'delivery_man_id')) {
            $getUser = $this->deliveryManRepo->getFirstWhere(params: ['id' => $request['delivery_man_id']]);
            $this->chattingRepo->updateAllWhere(
                params: ['admin_id' => $adminId, 'delivery_man_id' => $request['delivery_man_id']],
                data: ['seen_by_admin' => 1]);

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => $adminId, 'delivery_man_id' => $request['delivery_man_id']],
                whereNotNull: ['delivery_man_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $getUser, message: $chattingMessages, type: 'delivery_man');
        } elseif ($request->has(key: 'user_id')) {
            $getUser = $this->customerRepo->getFirstWhere(params: ['id' => $request['user_id']]);
            $this->chattingRepo->updateAllWhere(
                params: ['admin_id' => $adminId, 'user_id' => $request['user_id']],
                data: ['seen_by_admin' => 1]
            );

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => $adminId, 'user_id' => $request['user_id']],
                whereNotNull: ['user_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $getUser, message: $chattingMessages, type: 'customer');
        } elseif ($request->has(key: 'guest_id')) {
            $getUser = $this->guestUserData(guestId: $request['guest_id']);
            $this->chattingRepo->updateAllWhere(
                params: ['admin_id' => $adminId, 'guest_id' => $request['guest_id']],
                data: ['seen_by_admin' => 1]
            );

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => $adminId, 'guest_id' => $request['guest_id']],
                whereNotNull: ['guest_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $getUser, message: $chattingMessages, type: 'customer');
        }
        return response()->json($data);
    }

    /**
     * @param ChattingRequest $request
     * @return JsonResponse
     */
    public function addAdminMessage(ChattingRequest $request): JsonResponse
    {
        $data = [];
        $shop = [
            'name' => getWebConfig(name: 'company_name')
        ];
        $messageForm = (object)[
            'f_name' => 'admin',
            'shop' => (object)$shop,
        ];
        if ($request->has(key: 'delivery_man_id')) {
            $this->chattingRepo->add(
                data: $this->chattingService->addChattingData(
                    request: $request,
                    type: 'delivery-man',
                )
            );
            $deliveryMan = $this->deliveryManRepo->getFirstWhere(params: ['id' => $request['delivery_man_id']]);
            event(new ChattingEvent(key: 'message_from_admin', type: 'delivery_man', userData: $deliveryMan, messageForm: $messageForm));

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => 0, 'delivery_man_id' => $request['delivery_man_id']],
                whereNotNull: ['delivery_man_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $deliveryMan, message: $chattingMessages, type: 'delivery_man');
        } elseif ($request->has(key: 'user_id')) {
            $this->chattingRepo->add(
                data: $this->chattingService->addChattingData(
                    request: $request,
                    type: 'customer',
                )
            );
            $customer = $this->customerRepo->getFirstWhere(params: ['id' => $request['user_id']]);
            event(new ChattingEvent(key: 'message_from_admin', type: 'customer', userData: $customer, messageForm: $messageForm));

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => 0, 'user_id' => $request['user_id']],
                whereNotNull: ['user_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $customer, message: $chattingMessages, type: 'customer');
        } elseif ($request->has(key: 'guest_id')) {
            $this->chattingRepo->add(
                data: $this->chattingService->addChattingData(
                    request: $request,
                    type: 'customer',
                    guestId: $request['guest_id'],
                )
            );
            $guestUser = $this->guestUserData(guestId: $request['guest_id']);
            event(new ChattingEvent(key: 'message_from_admin', type: 'customer', userData: $guestUser, messageForm: $messageForm));

            $chattingMessages = $this->chattingRepo->getListWhereNotNull(
                orderBy: ['id' => 'DESC'],
                filters: ['admin_id' => 0, 'guest_id' => $request['guest_id']],
                whereNotNull: ['guest_id', 'admin_id'],
                dataLimit: 'all'
            );
            $data = self::getRenderMessagesView(user: $guestUser, message: $chattingMessages, type: 'customer');
        }
        return response()->json($data);
    }

    /**
     * @param string $tableName
     * @param string $orderBy
     * @param string|int|null $id
     * @return Collection
     */
    protected function getChatList(string $tableName, string $orderBy, string|int $id = null): Collection
    {
        $adminId = 0;
        $columnName = $tableName == 'users' ? 'user_id' : 'delivery_man_id';
        $filters = isset($id) ? ['chattings.admin_id' => $adminId, $columnName => $id] : ['chattings.admin_id' => $adminId];
        return $this->chattingRepo->getListBySelectWhere(
            joinColumn: [$tableName, $tableName . '.id', '=', 'chattings.' . $columnName],
            select: ['chattings.*', $tableName . '.f_name', $tableName . '.l_name', $tableName . '.image', $tableName . '.country_code', $tableName . '.phone'],
            filters: $filters,
            orderBy: ['chattings.id' => $orderBy],
        );
    }

    /**
     * Builds a fallback "user" record for a guest thread, shaped so it works
     * with both array-access (getRenderMessagesView) and the admin blade view.
     * NOTE: adjust the placeholder image path below to a real default-avatar
     * asset that exists in your admin theme.
     *
     * @param string $guestId
     * @return array
     */
    private function guestUserData(string $guestId): array
    {
        return [
            'id' => $guestId,
            'guest_id' => $guestId,
            'is_guest' => true,
            'f_name' => 'Guest',
            'l_name' => '#' . substr($guestId, 0, 8),
            'country_code' => '',
            'phone' => '',
            'image' => null, // TODO: point this at a real default-avatar asset path
        ];
    }

    /**
     * @param object|array $user
     * @param object $message
     * @param string $type
     * @return array
     */
    protected function getRenderMessagesView(object|array $user, object $message, string $type): array
    {
        $isGuest = is_array($user) && ($user['is_guest'] ?? false);

        $userData = [
            'name' => $user['f_name'] . ' ' . $user['l_name'],
            'phone' => $user['country_code'] . $user['phone'],
            'detailsRoute' => (!$isGuest && $type == 'customer') ? route('admin.customer.view', $user['id']) : '#',
        ];

        $userData['image'] = $isGuest
            ? $user['image']
            : getStorageImages(path: $user->image_full_url, type: 'backend-profile');

        return [
            'userData' => $userData,
            'chattingMessages' => view('admin-views.chatting.messages', [
                'lastChatUser' => $user,
                'userType' => $type,
                'chattingMessages' => $message
            ])->render(),
        ];
    }

    public function getNewNotification(): JsonResponse
    {
        $chatting = $this->chattingRepo->getListWhereNotNull(
            filters: ['admin_id' => 0, 'seen_by_admin' => 0, 'notification_receiver' => 'admin', 'seen_notification' => 0],
            whereNotNull: ['admin_id'],
        )->count();

        $this->chattingRepo->updateListWhereNotNull(
            filters: ['admin_id' => 0, 'seen_by_admin' => 0, 'notification_receiver' => 'admin', 'seen_notification' => 0],
            whereNotNull: ['admin_id'],
            data: ['seen_notification' => 1]
        );

        return response()->json([
            'newMessagesExist' => $chatting,
            'message' => $chatting > 1 ? $chatting . ' ' . translate('New_Message') : translate('New_Message'),
        ]);
    }
}