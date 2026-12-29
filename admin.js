(() => {
const cfg=window.BOUDA_CONFIG||{},$=id=>document.getElementById(id);let sb;
function msg(t){$("msg").hidden=false;$("msg").textContent=t}
async function check(){
const {data:{session}}=await sb.auth.getSession();
if(!session){$("login").hidden=false;$("dash").hidden=true;return}
const {data,error}=await sb.from("bouda_admins").select("user_id").eq("user_id",session.user.id).maybeSingle();
if(error||!data){await sb.auth.signOut();$("login").hidden=false;$("dash").hidden=true;msg("هذا الحساب ليس مديراً. أضفه إلى جدول bouda_admins من SQL Editor.");return}
$("login").hidden=true;$("dash").hidden=false;$("user").textContent=session.user.email;await load()
}
async function load(){
const {data,error}=await sb.from("bouda_products").select("*").order("sort_order");
if(error){msg(error.message);return}
$("rows").innerHTML=(data||[]).map(p=>`<tr data-id="${p.id}"><td>${p.name_ar}</td><td><input class="price" type="number" min="0" step="50" value="${p.price_dzd??""}" placeholder="عند الاستفسار"></td><td><select class="avail"><option value="true" ${p.is_available?"selected":""}>متوفر</option><option value="false" ${!p.is_available?"selected":""}>غير متوفر</option></select></td><td><button class="save">حفظ</button></td></tr>`).join("");
document.querySelectorAll(".save").forEach(b=>b.onclick=async()=>{let tr=b.closest("tr"),v=tr.querySelector(".price").value.trim(),price=v===""?null:Number(v);if(price!==null&&(!Number.isInteger(price)||price<0)){msg("أدخل سعراً صحيحاً.");return}b.disabled=true;const {error}=await sb.from("bouda_products").update({price_dzd:price,is_available:tr.querySelector(".avail").value==="true"}).eq("id",tr.dataset.id);b.disabled=false;msg(error?"فشل الحفظ: "+error.message:"تم حفظ التعديل بنجاح.")})
}
async function init(){
if(!window.supabase||!cfg.SUPABASE_URL||cfg.SUPABASE_URL.includes("YOUR-")||!cfg.SUPABASE_PUBLISHABLE_KEY||cfg.SUPABASE_PUBLISHABLE_KEY.includes("YOUR_")){msg("أكمل config.js أولاً.");return}
sb=window.supabase.createClient(cfg.SUPABASE_URL,cfg.SUPABASE_PUBLISHABLE_KEY);
$("form").onsubmit=async e=>{e.preventDefault();const {error}=await sb.auth.signInWithPassword({email:$("email").value,password:$("pass").value});if(error)msg("تعذر الدخول: "+error.message);else await check()};
$("logout").onclick=async()=>{await sb.auth.signOut();await check()};await check()
}init()
})();