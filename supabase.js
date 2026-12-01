
import { createClient } from
  "https://esm.sh/@supabase/supabase-js@2";

// Konfigurasi Supabase
const SUPABASE_URL = "https://ljjpftlrhfwadyjdifkt.supabase.co";
const SUPABASE_KEY = "sb_publishable_fXPyod53bWjFXImtKc0inw_CHGCkVFH";

// Membuat koneksi
export const supabase = createClient(
  SUPABASE_URL,
  SUPABASE_KEY
);
