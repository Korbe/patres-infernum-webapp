export type ClubEvent = {
    id: number;
    title: string;
    type: 'lauf' | 'ausstellung';
    starts_on: string;
    ends_on: string | null;
    starts_at: string | null;
    location: string | null;
    description: string | null;
    is_own: boolean;
};

export type Member = {
    id: number;
    name: string;
    role: string;
    image_url: string | null;
    thumb_url: string | null;
    sort_order: number;
};

export type GalleryImage = {
    id: number;
    image_url: string;
    thumb_url: string;
    width: number;
    height: number;
    caption: string | null;
};

export type Post = {
    id: number;
    title: string;
    slug: string;
    body: string | null;
    image_url: string | null;
    thumb_url: string | null;
    image_width: number | null;
    image_height: number | null;
    published_at: string | null;
};

export type HostedRun = {
    id: number;
    title: string;
    slug: string;
    takes_place_at: string;
    location: string;
    registration_deadline: string;
    registration_enabled: boolean;
    intro: string;
    info: string;
    terms: string;
    is_open: boolean;
};

export type RegistrationStatus = 'neu' | 'zugesagt' | 'abgesagt';

export type RegistrationListItem = {
    id: number;
    status: RegistrationStatus;
    club_name: string;
    chair_name: string;
    phone: string;
    email: string;
    participants_count: number;
    runners_count: number;
    arrival: string;
    created_at: string;
};

export type Registration = RegistrationListItem & {
    address: string;
    zvr: string;
    arrival_label: string;
    founded_year: number;
    mask_carver: string;
    fur_supplier: string;
    members_count: number;
    history: string;
    counter_invitation_label: string;
    participant_list_name: string | null;
    has_participant_list: boolean;
    signature_name: string;
    terms_snapshot: string;
    terms_accepted_at: string;
    decided_at: string | null;
    hosted_run_id: number;
    hosted_run: Pick<HostedRun, 'id' | 'title' | 'takes_place_at'>;
};

export type Club = {
    name: string;
    chair: string;
    street: string;
    city: string;
    country: string;
    email: string;
    phones: string[];
    zvr: string | null;
    facebook: string;
    instagram: string;
    analyticsId: string | null;
};

export type Option = { value: string; label: string };

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};
