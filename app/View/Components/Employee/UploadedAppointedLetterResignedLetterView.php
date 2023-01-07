<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class UploadedAppointedLetterResignedLetterView extends Component
{
    public String|null $appointedLetterAttachLink;

    public String|null $resignedLetterAttachLink;

    public function __construct($appointedLetterAttachLink, $resignedLetterAttachLink)
    {
        $this->appointedLetterAttachLink = $appointedLetterAttachLink;
        $this->resignedLetterAttachLink = $resignedLetterAttachLink;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.employee.uploaded-appointed-letter-resigned-letter-view');
    }
}
