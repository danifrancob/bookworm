-- Run manually in the Supabase SQL Editor. This script creates tables only when absent.
create extension if not exists pgcrypto;

create table if not exists public.usuarios (
    id uuid primary key default gen_random_uuid(),
    name varchar(100) not null,
    email varchar(254) not null unique,
    password_hash text not null,
    created_at timestamptz not null default now()
);

create table if not exists public.categorias (
    id uuid primary key default gen_random_uuid(),
    name varchar(80) not null unique,
    created_at timestamptz not null default now()
);

create table if not exists public.preferencias_lectura (
    user_id uuid not null references public.usuarios(id) on delete cascade,
    category_id uuid not null references public.categorias(id) on delete cascade,
    primary key (user_id, category_id)
);

create table if not exists public.documentos (
    id uuid primary key default gen_random_uuid(),
    category_id uuid not null references public.categorias(id) on delete restrict,
    title varchar(200) not null,
    author varchar(160) not null,
    description text not null default '',
    cover_url text,
    created_at timestamptz not null default now()
);

create table if not exists public.ejemplares (
    id uuid primary key default gen_random_uuid(),
    document_id uuid not null references public.documentos(id) on delete cascade,
    owner_id uuid references public.usuarios(id) on delete set null,
    status varchar(20) not null default 'available'
        check (status in ('available', 'on_loan', 'inactive')),
    created_at timestamptz not null default now()
);

create table if not exists public.prestamos (
    id uuid primary key default gen_random_uuid(),
    copy_id uuid not null references public.ejemplares(id) on delete restrict,
    borrower_id uuid not null references public.usuarios(id) on delete restrict,
    borrowed_at timestamptz not null default now(),
    due_at date not null default (current_date + 14),
    returned_at timestamptz,
    status varchar(20) not null default 'active'
        check (status in ('active', 'returned', 'cancelled')),
    check (returned_at is null or returned_at >= borrowed_at)
);

create index if not exists documents_category_idx on public.documentos(category_id);
create index if not exists copies_document_status_idx on public.ejemplares(document_id, status);
create index if not exists loans_borrower_date_idx on public.prestamos(borrower_id, borrowed_at desc);
create unique index if not exists loans_one_active_copy_idx
    on public.prestamos(copy_id) where status = 'active';

alter table public.usuarios enable row level security;
alter table public.categorias enable row level security;
alter table public.preferencias_lectura enable row level security;
alter table public.documentos enable row level security;
alter table public.ejemplares enable row level security;
alter table public.prestamos enable row level security;

-- The browser never receives the service-role key. PHP accesses these tables server-side.
revoke all on public.usuarios, public.categorias, public.preferencias_lectura, public.documentos, public.ejemplares, public.prestamos
    from public, anon, authenticated;
grant select, insert, update, delete on public.usuarios, public.categorias, public.preferencias_lectura, public.documentos, public.ejemplares, public.prestamos
    to service_role;

create or replace function public.request_loan(p_user_id uuid, p_copy_id uuid)
returns public.prestamos
language plpgsql
security definer
set search_path = ''
as $$
declare
    selected_copy public.ejemplares;
    created_loan public.prestamos;
begin
    select * into selected_copy
    from public.ejemplares
    where id = p_copy_id
    for update;

    if not found or selected_copy.status <> 'available' then
        raise exception 'El ejemplar ya no está disponible.';
    end if;
    if selected_copy.owner_id = p_user_id then
        raise exception 'No puedes solicitar tu propio ejemplar.';
    end if;

    update public.ejemplares set status = 'on_loan' where id = p_copy_id;
    insert into public.prestamos (copy_id, borrower_id)
    values (p_copy_id, p_user_id)
    returning * into created_loan;
    return created_loan;
end;
$$;

create or replace function public.return_loan(p_user_id uuid, p_loan_id uuid)
returns public.prestamos
language plpgsql
security definer
set search_path = ''
as $$
declare
    current_loan public.prestamos;
begin
    select * into current_loan
    from public.prestamos
    where id = p_loan_id and borrower_id = p_user_id and status = 'active'
    for update;

    if not found then
        raise exception 'No se encontró un préstamo activo para devolver.';
    end if;

    update public.prestamos
    set status = 'returned', returned_at = now()
    where id = p_loan_id
    returning * into current_loan;
    update public.ejemplares set status = 'available' where id = current_loan.copy_id;
    return current_loan;
end;
$$;

create or replace function public.save_reading_preferences(p_user_id uuid, p_category_names text[])
returns jsonb
language plpgsql
security definer
set search_path = ''
as $$
declare
    saved_names jsonb;
begin
    if cardinality(p_category_names) > 6
       or exists (select 1 from unnest(p_category_names) as requested(name) group by name having count(*) > 1)
       or exists (
           select 1 from unnest(p_category_names) as requested(name)
           left join public.categorias category on category.name = requested.name
           where category.id is null
       ) then
        raise exception 'Una o más preferencias no son válidas.';
    end if;

    delete from public.preferencias_lectura where user_id = p_user_id;
    insert into public.preferencias_lectura (user_id, category_id)
    select p_user_id, category.id
    from public.categorias category
    where category.name = any(p_category_names);

    select coalesce(jsonb_agg(category.name order by category.name), '[]'::jsonb)
    into saved_names
    from public.preferencias_lectura preference
    join public.categorias category on category.id = preference.category_id
    where preference.user_id = p_user_id;
    return saved_names;
end;
$$;

revoke all on function public.request_loan(uuid, uuid) from public, anon, authenticated;
revoke all on function public.return_loan(uuid, uuid) from public, anon, authenticated;
revoke all on function public.save_reading_preferences(uuid, text[]) from public, anon, authenticated;
grant execute on function public.request_loan(uuid, uuid) to service_role;
grant execute on function public.return_loan(uuid, uuid) to service_role;
grant execute on function public.save_reading_preferences(uuid, text[]) to service_role;
