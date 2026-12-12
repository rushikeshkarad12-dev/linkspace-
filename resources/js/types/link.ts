export interface Link {
    id: number;
    user_id: number;
    title: string;
    url: string;
    created_at: string;
}

export interface User {
    id: number;
    name: string;
    email: string;
    username: string | null;
}

export interface Profile {
    name: string;
    links: Link[];
}
