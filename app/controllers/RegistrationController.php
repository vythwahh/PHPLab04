<?php
declare(strict_types=1);

final class RegistrationController extends Controller
{
    private RegistrationModel $registrations;

    public function __construct()
    {
        $this->registrations = new RegistrationModel();
    }

    public function index(): void
    {
        $me   = Auth::requireLogin();
        $rows = $this->registrations->listFor($me->id);

        $this->view('registrations/index', [
            'title' => 'Sự kiện của tôi',
            'rows'  => $rows,
        ]);
    }

    public function store(string $id): void
    {
        $me = Auth::requireLogin();
        Csrf::verify();

        $eventId = $this->toId($id);
        if ($eventId === null) {
            abort(404, 'Sự kiện không tồn tại.');
        }

        $ticketCode = is_string($_POST['ticket'] ?? null) ? $_POST['ticket'] : '';

        try {
            $result = $this->registrations->register($eventId, $me->id, $ticketCode);
            Flash::set('success', 'Đăng ký thành công (' . $result['pricing']->label() . ').');
            $this->redirect('/my-events');
        } catch (DomainException $ex) {
            if ($ex->getCode() === 404) {
                abort(404, $ex->getMessage());
            }
            Flash::set('error', $ex->getMessage());
            $this->redirect('/events/' . $eventId);
        }
    }

    public function cancel(string $id): void
    {
        $me = Auth::requireLogin();
        Csrf::verify();

        $regId = $this->toId($id);
        if ($regId === null) {
            abort(404, 'Lượt đăng ký không tồn tại.');
        }

        $reg = $this->registrations->findWithEvent($regId);
        if ($reg === null) {
            abort(404, 'Lượt đăng ký không tồn tại.');
        }

        if ((int) $reg['user_id'] !== $me->id) {
            abort(403, 'Bạn không thể huỷ đăng ký của người khác.');
        }

        $startAt = new DateTimeImmutable((string) $reg['start_at']);
        if ($startAt <= new DateTimeImmutable()) {
            Flash::set('error', 'Không thể huỷ đăng ký của sự kiện đã diễn ra.');
            $this->redirect('/my-events');
        }

        $this->registrations->delete($regId);
        Flash::set('success', 'Đã huỷ đăng ký sự kiện "' . $reg['event_title'] . '".');
        $this->redirect('/my-events');
    }
}
