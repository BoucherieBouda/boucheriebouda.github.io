-- نفّذ هذا الملف في Supabase SQL Editor فقط.
-- يستخدم أسماء bouda_ لتجنب المساس بقاعدة OUEDY أو جدول products الحالي.

create table if not exists public.bouda_products (
 id text primary key,
 category text not null check(category in ('lamb','veal','poultry','grill')),
 name_ar text not null,
 price_dzd integer null check(price_dzd is null or price_dzd >= 0),
 is_available boolean not null default true,
 sort_order integer not null default 0,
 updated_at timestamptz not null default now()
);
create table if not exists public.bouda_admins (
 user_id uuid primary key references auth.users(id) on delete cascade
);
create or replace function public.bouda_touch_updated_at()
returns trigger language plpgsql as $$
begin new.updated_at=now(); return new; end; $$;
drop trigger if exists bouda_products_touch on public.bouda_products;
create trigger bouda_products_touch before update on public.bouda_products
for each row execute function public.bouda_touch_updated_at();

alter table public.bouda_products enable row level security;
alter table public.bouda_admins enable row level security;
drop policy if exists "bouda public read" on public.bouda_products;
create policy "bouda public read" on public.bouda_products for select to anon,authenticated using(true);
drop policy if exists "bouda admin update" on public.bouda_products;
create policy "bouda admin update" on public.bouda_products for update to authenticated
using(exists(select 1 from public.bouda_admins a where a.user_id=auth.uid()))
with check(exists(select 1 from public.bouda_admins a where a.user_id=auth.uid()));
drop policy if exists "bouda admin reads own record" on public.bouda_admins;
create policy "bouda admin reads own record" on public.bouda_admins for select to authenticated using(user_id=auth.uid());
grant select on public.bouda_products to anon,authenticated;
grant update(price_dzd,is_available) on public.bouda_products to authenticated;
grant select on public.bouda_admins to authenticated;

insert into public.bouda_products(id,category,name_ar,price_dzd,is_available,sort_order) values
('l2','lamb','فخذ الخروف',3200,true,1),
('l6','lamb','فيلي الخروف',3200,true,2),
('l1','lamb','كتف الخروف',3200,true,3),
('l3','lamb','أضلاع الخروف',3200,true,4),
('l4','lamb','رقبة الخروف',null,true,5),
('l5','lamb','كبدة الخروف',null,true,6),
('v1','veal','شريحة العجل',3300,true,7),
('v2','veal','لحمة الورك',2900,true,8),
('v3','veal','فيلي العجل',3700,true,9),
('v4','veal','أضلاع العجل',3000,true,10),
('v5','veal','رقبة العجل',null,true,11),
('v6','veal','لحم دون عظم (مفروم)',2800,true,12),
('v7','veal','صدر العجل',2300,true,13),
('v8','veal','كبدة العجل',5000,true,14),
('v9','veal','قلب العجل',3500,true,15),
('v10','veal','لسان العجل',2000,true,16),
('v12','veal','لحم بالعظم',null,true,17),
('p1','poultry','دجاج كامل',null,true,18),
('p2','poultry','شرائح صدر الدجاج',null,true,19),
('p3','poultry','أفخاذ الدجاج',null,true,20),
('p5','poultry','هيكل الدجاج',null,true,21),
('p6','poultry','كبد الدجاج',null,true,22),
('p7','poultry','حواصل الدجاج',null,true,23),
('t1','poultry','صدر الديك الرومي',null,true,24),
('t2','poultry','أضلاع الديك الرومي',null,true,25),
('g1','grill','مرقاز',2000,true,26)
on conflict(id) do nothing;

-- أنشئ مستخدم المدير من Authentication > Users أولاً.
-- ثم استبدل UUID أدناه بمعرّف المستخدم الحقيقي ونفّذ السطر:
-- insert into public.bouda_admins(user_id) values ('UUID-HERE');
