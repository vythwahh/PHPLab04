<?php
declare(strict_types=1);

final class EventController extends Controller
{
    private EventModel $events;
    private RegistrationModel $registrations;
    private ImageUploader $uploader;

    public function __construct()
    {
        $this->events        = new EventModel();
        $this->registrations = new RegistrationModel();
        $this->uploader      = new ImageUploader(BASE_PATH . '/public/uploads/events', (int) config('upload_max_bytes'));
    }

    public function index(): void
    {
        $filters = [
            'q'        => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'category' => is_string($_GET['category'] ?? null) ? $_GET['category'] : '',
            'when'     => is_string($_GET['when'] ?? null) ? $_GET['when'] : 'upcoming',
            'sort'     => is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'soon',
            'page'     => max(1, (int) ($_GET['page'] ?? 1)),
        ];
        $result = $this->events->search($filters, (int) config('per_page'));

        $this->view('events/index', [
            'title'   => 'Sự kiện',
            'filters' => $filters,
            'result'  => $result,
        ]);
    }

    public function show(string $id): void
    {
        $event = $this->findOr404($id);
        $me    = Auth::user();
        $myReg = $me ? $this->registrations->findByEventAndUser($event->id(), $me->id) : null;

        $this->view('events/show', [
            'title'   => $event->title(),
            'event'   => $event,
            'tickets' => Tickets::availableFor($event),
            'myReg'   => $myReg,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole('admin');
        $this->view('events/form', [
            'title'        => 'Tạo sự kiện',
            'action'       => '/events',
            'submitLabel'  => 'Tạo sự kiện',
            'cancelUrl'    => '/events',
            'data'         => [
                'title' => '', 'description' => '', 'category' => '',
                'location' => '', 'start_at' => '', 'capacity' => '0', 'price' => '0',
            ],
            'errors'       => [],
            'currentImage' => null,
        ]);
    }

    public function store(): void
    {
        $me = Auth::requireRole('admin');
        Csrf::verify();

        [$event, $errors, $data] = Event::fromInput($_POST, 0, null, null, $me->id);
        $imageName = null;

        try {
            $imageName = $this->uploader->save($_FILES['image'] ?? null);
        } catch (RuntimeException $ex) {
            $errors['image'] = $ex->getMessage();
        }

        if ($errors !== [] || $event === null) {
            $this->uploader->delete($imageName);
            $this->view('events/form', [
                'title'        => 'Tạo sự kiện',
                'action'       => '/events',
                'submitLabel'  => 'Tạo sự kiện',
                'cancelUrl'    => '/events',
                'data'         => $data,
                'errors'       => $errors,
                'currentImage' => null,
            ], 422);
            return;
        }

        $event->setImage($imageName);
        try {
            $newId = $this->events->insert($event, $me->id);
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $this->uploader->delete($imageName);
            abort(500, 'Không thể tạo sự kiện lúc này.');
        }

        Flash::set('success', 'Đã tạo sự kiện thành công.');
        $this->redirect("/events/{$newId}");
    }

    public function edit(string $id): void
    {
        Auth::requireRole('admin');
        $event = $this->findOr404($id);

        if ($event->hasStarted()) {
            Flash::set('error', 'Không thể sửa sự kiện đã diễn ra.');
            $this->redirect('/events/' . $event->id());
        }

        $this->view('events/form', [
            'title'        => 'Sửa sự kiện',
            'action'       => '/events/' . $event->id(),
            'submitLabel'  => 'Lưu thay đổi',
            'cancelUrl'    => '/events/' . $event->id(),
            'data'         => [
                'title'       => $event->title(),
                'description' => $event->description(),
                'category'    => $event->category(),
                'location'    => $event->location(),
                'start_at'    => $event->startAtLocal(),
                'capacity'    => (string) $event->capacity(),
                'price'       => (string) $event->price(),
            ],
            'errors'       => [],
            'currentImage' => $event->image(),
        ]);
    }

    public function update(string $id): void
    {
        $me = Auth::requireRole('admin');
        Csrf::verify();
        $old = $this->findOr404($id);

        if ($old->hasStarted()) {
            abort(422, 'Không thể sửa sự kiện đã diễn ra.');
        }

        [$event, $errors, $data] = Event::fromInput(
            $_POST,
            $old->registered(),
            $old->id(),
            $old->image(),
            $old->createdBy() ?? $me->id
        );
        $newImage = null;

        try {
            $newImage = $this->uploader->save($_FILES['image'] ?? null);
        } catch (RuntimeException $ex) {
            $errors['image'] = $ex->getMessage();
        }

        if ($errors !== [] || $event === null) {
            $this->uploader->delete($newImage);
            $this->view('events/form', [
                'title'        => 'Sửa sự kiện',
                'action'       => '/events/' . $old->id(),
                'submitLabel'  => 'Lưu thay đổi',
                'cancelUrl'    => '/events/' . $old->id(),
                'data'         => $data,
                'errors'       => $errors,
                'currentImage' => $old->image(),
            ], 422);
            return;
        }

        if ($newImage !== null) {
            $event->setImage($newImage);
        }

        try {
            $this->events->updateEvent($event);
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $this->uploader->delete($newImage);
            abort(500, 'Không thể cập nhật sự kiện lúc này.');
        }

        if ($newImage !== null) {
            $this->uploader->delete($old->image());
        }

        Flash::set('success', 'Đã cập nhật sự kiện.');
        $this->redirect('/events/' . $old->id());
    }

    public function destroy(string $id): void
    {
        Auth::requireRole('admin');
        Csrf::verify();
        $event = $this->findOr404($id);

        if ($event->registered() > 0) {
            Flash::set('error', 'Không thể xoá sự kiện đã có người đăng ký (' . $event->registered() . ' người).');
            $this->redirect('/events/' . $event->id());
        }

        try {
            if ($this->events->delete($event->id())) {
                $this->uploader->delete($event->image());
                Flash::set('success', 'Đã xoá sự kiện.');
            }
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            Flash::set('error', 'Không thể xoá sự kiện đã có người đăng ký.');
            $this->redirect('/events/' . $event->id());
        }

        $this->redirect('/events');
    }

    public function attendees(string $id): void
    {
        Auth::requireRole('admin');
        $event   = $this->findOr404($id);
        $rows    = $this->registrations->attendees($event->id());
        $revenue = (int) array_sum(array_column($rows, 'price_paid'));

        $this->view('events/attendees', [
            'title'   => 'Người tham gia — ' . $event->title(),
            'event'   => $event,
            'rows'    => $rows,
            'revenue' => $revenue,
        ]);
    }

    private function findOr404(string $rawId): Event
    {
        $id    = $this->toId($rawId);
        $event = $id ? $this->events->findEvent($id) : null;
        if ($event === null) {
            abort(404, 'Sự kiện không tồn tại.');
        }
        return $event;
    }
}
