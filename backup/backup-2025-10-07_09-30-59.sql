--
-- PostgreSQL database dump
--

-- Dumped from database version 17.3
-- Dumped by pg_dump version 17.3

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: capillas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.capillas (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    estado character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.capillas OWNER TO postgres;

--
-- Name: capillas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.capillas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.capillas_id_seq OWNER TO postgres;

--
-- Name: capillas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.capillas_id_seq OWNED BY public.capillas.id;


--
-- Name: certificados; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.certificados (
    id bigint NOT NULL,
    num_cer integer NOT NULL,
    nom_sol_cer character varying(255) NOT NULL,
    tipo_cer character varying(255) NOT NULL,
    fecha_cer timestamp(0) without time zone NOT NULL,
    id_usu_1 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.certificados OWNER TO postgres;

--
-- Name: certificados_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.certificados_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.certificados_id_seq OWNER TO postgres;

--
-- Name: certificados_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.certificados_id_seq OWNED BY public.certificados.id;


--
-- Name: comprobantes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.comprobantes (
    id bigint NOT NULL,
    nom_com character varying(255),
    det_com character varying(255),
    tip_com character varying(255),
    carnet_com character varying(255),
    monto_com character varying(255),
    monto_lit_com character varying(255),
    cel_com character varying(255),
    fecha_com timestamp(0) without time zone NOT NULL,
    id_usu_3 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.comprobantes OWNER TO postgres;

--
-- Name: comprobantes_evento; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.comprobantes_evento (
    id bigint NOT NULL,
    id_evento bigint NOT NULL,
    codigo_comprobante character varying(255) NOT NULL,
    fecha_generado timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    generado_por bigint,
    estado_pago character varying(255) DEFAULT 'pendiente'::character varying NOT NULL,
    monto numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT comprobantes_evento_estado_pago_check CHECK (((estado_pago)::text = ANY (ARRAY[('pendiente'::character varying)::text, ('pagado'::character varying)::text, ('rechazado'::character varying)::text])))
);


ALTER TABLE public.comprobantes_evento OWNER TO postgres;

--
-- Name: comprobantes_evento_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.comprobantes_evento_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.comprobantes_evento_id_seq OWNER TO postgres;

--
-- Name: comprobantes_evento_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.comprobantes_evento_id_seq OWNED BY public.comprobantes_evento.id;


--
-- Name: comprobantes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.comprobantes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.comprobantes_id_seq OWNER TO postgres;

--
-- Name: comprobantes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.comprobantes_id_seq OWNED BY public.comprobantes.id;


--
-- Name: det_mats; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.det_mats (
    id bigint NOT NULL,
    reg_mat_civ_dma character varying(255),
    lug_mat_civ_dma character varying(255),
    fec_mat_civ_dma date,
    lib_mat_civ_dma character varying(255),
    par_mat_civ_dma character varying(255),
    nom_test_1_dma character varying(255),
    nom_test_2_dma character varying(255),
    id_per_2 bigint,
    id_sac_1 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_per_3 bigint NOT NULL
);


ALTER TABLE public.det_mats OWNER TO postgres;

--
-- Name: det_mats_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.det_mats_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.det_mats_id_seq OWNER TO postgres;

--
-- Name: det_mats_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.det_mats_id_seq OWNED BY public.det_mats.id;


--
-- Name: det_pads; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.det_pads (
    id bigint NOT NULL,
    id_pad_1 bigint,
    id_sac_3 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.det_pads OWNER TO postgres;

--
-- Name: det_pads_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.det_pads_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.det_pads_id_seq OWNER TO postgres;

--
-- Name: det_pads_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.det_pads_id_seq OWNED BY public.det_pads.id;


--
-- Name: det_pars; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.det_pars (
    id bigint NOT NULL,
    id_mie_3 bigint,
    id_par_1 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.det_pars OWNER TO postgres;

--
-- Name: det_pars_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.det_pars_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.det_pars_id_seq OWNER TO postgres;

--
-- Name: det_pars_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.det_pars_id_seq OWNED BY public.det_pars.id;


--
-- Name: det_usus; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.det_usus (
    id bigint NOT NULL,
    id_mie_2 bigint,
    id_sac_2 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.det_usus OWNER TO postgres;

--
-- Name: det_usus_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.det_usus_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.det_usus_id_seq OWNER TO postgres;

--
-- Name: det_usus_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.det_usus_id_seq OWNED BY public.det_usus.id;


--
-- Name: documentos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.documentos (
    id bigint NOT NULL,
    url_doc character varying(255),
    nom_doc character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    id_sacramento bigint NOT NULL,
    tipo_documento character varying(255) NOT NULL,
    descripcion text,
    estado character varying(255) DEFAULT 'pendiente'::character varying NOT NULL,
    fecha_entrega date,
    observaciones text,
    id_usu_4 bigint,
    id_usu_5 bigint,
    id_usu_6 bigint,
    codigo character varying(255),
    CONSTRAINT documentos_estado_check CHECK (((estado)::text = ANY (ARRAY[('pendiente'::character varying)::text, ('recibido'::character varying)::text, ('aprobado'::character varying)::text, ('rechazado'::character varying)::text])))
);


ALTER TABLE public.documentos OWNER TO postgres;

--
-- Name: documentos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.documentos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.documentos_id_seq OWNER TO postgres;

--
-- Name: documentos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.documentos_id_seq OWNED BY public.documentos.id;


--
-- Name: eventos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.eventos (
    id bigint NOT NULL,
    tipo_eve character varying(255) NOT NULL,
    id_usu_3 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    fecha_eve date NOT NULL,
    hora_eve time(0) without time zone NOT NULL,
    estado character varying(255) DEFAULT 'pendiente'::character varying NOT NULL,
    detalle text,
    id_par_3 bigint
);


ALTER TABLE public.eventos OWNER TO postgres;

--
-- Name: eventos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.eventos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.eventos_id_seq OWNER TO postgres;

--
-- Name: eventos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.eventos_id_seq OWNED BY public.eventos.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: libros; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.libros (
    id bigint NOT NULL,
    num_lib_lib character varying(255),
    num_pag_lib character varying(255),
    num_par_lib character varying(255),
    id_sac_4 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.libros OWNER TO postgres;

--
-- Name: libros_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.libros_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.libros_id_seq OWNER TO postgres;

--
-- Name: libros_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.libros_id_seq OWNED BY public.libros.id;


--
-- Name: miembros; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.miembros (
    id bigint NOT NULL,
    nom_mie character varying(255) NOT NULL,
    ape_pat_mie character varying(255) NOT NULL,
    ape_mat_mie character varying(255),
    cel_mie character varying(255),
    carnet_mie character varying(255),
    foto_mie character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.miembros OWNER TO postgres;

--
-- Name: miembros_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.miembros_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.miembros_id_seq OWNER TO postgres;

--
-- Name: miembros_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.miembros_id_seq OWNED BY public.miembros.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.notas (
    id bigint NOT NULL,
    desc_not character varying(255),
    tipo_not character varying(255),
    id_sac_5 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.notas OWNER TO postgres;

--
-- Name: notas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.notas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.notas_id_seq OWNER TO postgres;

--
-- Name: notas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.notas_id_seq OWNED BY public.notas.id;


--
-- Name: padrinos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.padrinos (
    id bigint NOT NULL,
    nom_com_pad character varying(100),
    num_pad integer,
    genero_pad character varying(255),
    carnet_pad character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.padrinos OWNER TO postgres;

--
-- Name: padrinos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.padrinos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.padrinos_id_seq OWNER TO postgres;

--
-- Name: padrinos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.padrinos_id_seq OWNED BY public.padrinos.id;


--
-- Name: parroquias; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.parroquias (
    id bigint NOT NULL,
    nom_par character varying(255) NOT NULL,
    telefono_par character varying(255) NOT NULL,
    pais_par character varying(255) NOT NULL,
    municipio_par character varying(255) NOT NULL,
    ciudad_par character varying(255) NOT NULL,
    provincia_par character varying(255) NOT NULL,
    calle_par character varying(255) NOT NULL,
    estado_par character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    coordenadas character varying(255),
    id_capilla bigint
);


ALTER TABLE public.parroquias OWNER TO postgres;

--
-- Name: parroquias_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.parroquias_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.parroquias_id_seq OWNER TO postgres;

--
-- Name: parroquias_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.parroquias_id_seq OWNED BY public.parroquias.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: personas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.personas (
    id bigint NOT NULL,
    nom_per character varying(100) NOT NULL,
    ap_pat_per character varying(100) NOT NULL,
    ap_mat_per character varying(100),
    fecha_nac_per date,
    lugar_nac_per character varying(150),
    genero_per character varying(10) NOT NULL,
    carnet_per character varying(100),
    estado_civ_per character varying(50),
    domicilio_per character varying(50),
    regis_civ_per character varying(50),
    part_civ_per character varying(50),
    lib_civ_per character varying(50),
    nom_pa_per character varying(100),
    ap_pat_pad_per character varying(100),
    ap_mat_pad_per character varying(100),
    nom_mad_per character varying(100),
    ap_pat_mad_per character varying(100),
    ap_mat_mad_per character varying(100),
    estado_per character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personas OWNER TO postgres;

--
-- Name: personas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.personas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.personas_id_seq OWNER TO postgres;

--
-- Name: personas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.personas_id_seq OWNED BY public.personas.id;


--
-- Name: rols; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.rols (
    id bigint NOT NULL,
    nom_rol character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.rols OWNER TO postgres;

--
-- Name: rols_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.rols_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.rols_id_seq OWNER TO postgres;

--
-- Name: rols_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.rols_id_seq OWNED BY public.rols.id;


--
-- Name: sacramentos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sacramentos (
    id bigint NOT NULL,
    tipo_sac character varying(50) NOT NULL,
    fecha_sac date NOT NULL,
    id_per_1 bigint,
    id_par_2 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.sacramentos OWNER TO postgres;

--
-- Name: sacramentos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.sacramentos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.sacramentos_id_seq OWNER TO postgres;

--
-- Name: sacramentos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.sacramentos_id_seq OWNED BY public.sacramentos.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: usuarios; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.usuarios (
    id bigint NOT NULL,
    correo_usu character varying(255) NOT NULL,
    contra_usu character varying(255) NOT NULL,
    estado_usu character varying(255),
    id_rol_1 bigint,
    id_mie_1 bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    remember_token character varying(100)
);


ALTER TABLE public.usuarios OWNER TO postgres;

--
-- Name: usuarios_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.usuarios_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuarios_id_seq OWNER TO postgres;

--
-- Name: usuarios_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.usuarios_id_seq OWNED BY public.usuarios.id;


--
-- Name: capillas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.capillas ALTER COLUMN id SET DEFAULT nextval('public.capillas_id_seq'::regclass);


--
-- Name: certificados id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.certificados ALTER COLUMN id SET DEFAULT nextval('public.certificados_id_seq'::regclass);


--
-- Name: comprobantes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes ALTER COLUMN id SET DEFAULT nextval('public.comprobantes_id_seq'::regclass);


--
-- Name: comprobantes_evento id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes_evento ALTER COLUMN id SET DEFAULT nextval('public.comprobantes_evento_id_seq'::regclass);


--
-- Name: det_mats id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_mats ALTER COLUMN id SET DEFAULT nextval('public.det_mats_id_seq'::regclass);


--
-- Name: det_pads id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pads ALTER COLUMN id SET DEFAULT nextval('public.det_pads_id_seq'::regclass);


--
-- Name: det_pars id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pars ALTER COLUMN id SET DEFAULT nextval('public.det_pars_id_seq'::regclass);


--
-- Name: det_usus id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_usus ALTER COLUMN id SET DEFAULT nextval('public.det_usus_id_seq'::regclass);


--
-- Name: documentos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos ALTER COLUMN id SET DEFAULT nextval('public.documentos_id_seq'::regclass);


--
-- Name: eventos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.eventos ALTER COLUMN id SET DEFAULT nextval('public.eventos_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: libros id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.libros ALTER COLUMN id SET DEFAULT nextval('public.libros_id_seq'::regclass);


--
-- Name: miembros id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.miembros ALTER COLUMN id SET DEFAULT nextval('public.miembros_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: notas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notas ALTER COLUMN id SET DEFAULT nextval('public.notas_id_seq'::regclass);


--
-- Name: padrinos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padrinos ALTER COLUMN id SET DEFAULT nextval('public.padrinos_id_seq'::regclass);


--
-- Name: parroquias id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.parroquias ALTER COLUMN id SET DEFAULT nextval('public.parroquias_id_seq'::regclass);


--
-- Name: personas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personas ALTER COLUMN id SET DEFAULT nextval('public.personas_id_seq'::regclass);


--
-- Name: rols id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.rols ALTER COLUMN id SET DEFAULT nextval('public.rols_id_seq'::regclass);


--
-- Name: sacramentos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sacramentos ALTER COLUMN id SET DEFAULT nextval('public.sacramentos_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: usuarios id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios ALTER COLUMN id SET DEFAULT nextval('public.usuarios_id_seq'::regclass);


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
laravel_cache_mauricio3@gmail.com|127.0.0.1:timer	i:1747270721;	1747270721
laravel_cache_mauricio3@gmail.com|127.0.0.1	i:1;	1747270721
laravel_cache_jahirpinto8@gmail.com|127.0.0.1:timer	i:1747270740;	1747270740
laravel_cache_jahirpinto8@gmail.com|127.0.0.1	i:1;	1747270740
laravel_cache_mauro@gmail.com|192.168.1.106:timer	i:1748170166;	1748170166
laravel_cache_mauro@gmail.com|192.168.1.106	i:1;	1748170166
laravel_cache_nicolortega131@gmail.com|192.168.1.100:timer	i:1748257607;	1748257607
laravel_cache_nicolortega131@gmail.com|192.168.1.100	i:1;	1748257607
laravel_cache_danner@gmail.com|127.0.0.1:timer	i:1749683608;	1749683608
laravel_cache_danner@gmail.com|127.0.0.1	i:1;	1749683608
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: capillas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.capillas (id, nombre, estado, created_at, updated_at) FROM stdin;
1	Gran Poder	activo	2025-05-18 05:00:17	2025-05-22 07:26:55
2	San Franciscano	inactivo	2025-05-18 05:40:11	2025-06-23 11:24:08
3	san martin	inactivo	2025-06-08 11:24:35	2025-06-23 11:24:09
4	san lorenzo	inactivo	2025-06-08 15:23:07	2025-06-23 11:24:11
\.


--
-- Data for Name: certificados; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.certificados (id, num_cer, nom_sol_cer, tipo_cer, fecha_cer, id_usu_1, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: comprobantes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.comprobantes (id, nom_com, det_com, tip_com, carnet_com, monto_com, monto_lit_com, cel_com, fecha_com, id_usu_3, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: comprobantes_evento; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.comprobantes_evento (id, id_evento, codigo_comprobante, fecha_generado, generado_por, estado_pago, monto, created_at, updated_at) FROM stdin;
3	17	CMP-UXFMTR	2025-06-12 16:10:46	5	pendiente	100.00	2025-06-12 20:10:45	2025-06-12 20:10:45
4	18	CMP-37FQ4K	2025-06-12 16:11:56	5	pendiente	100.00	2025-06-12 20:11:56	2025-06-12 20:11:56
5	19	CMP-EFPM2V	2025-06-12 16:18:42	5	pendiente	100.00	2025-06-12 20:18:42	2025-06-12 20:18:42
6	20	CMP-PN3XNM	2025-06-12 16:19:52	5	pendiente	100.00	2025-06-12 20:19:52	2025-06-12 20:19:52
7	21	CMP-LYTGGG	2025-06-12 16:27:37	5	pendiente	100.00	2025-06-12 20:27:37	2025-06-12 20:27:37
8	22	CMP-YQOMJ5	2025-06-12 16:30:03	5	pendiente	100.00	2025-06-12 20:30:03	2025-06-12 20:30:03
9	23	CMP-PYMM6Z	2025-06-12 17:26:30	5	pendiente	100.00	2025-06-12 21:26:30	2025-06-12 21:26:30
10	24	CMP-A5VI3L	2025-06-23 10:46:38	14	pendiente	100.00	2025-06-23 14:46:37	2025-06-23 14:46:37
11	25	CMP-VRAREO	2025-06-23 10:46:38	14	pendiente	100.00	2025-06-23 14:46:37	2025-06-23 14:46:37
12	26	CMP-0XND0J	2025-06-24 12:42:32	14	pendiente	100.00	2025-06-24 16:42:32	2025-06-24 16:42:32
13	27	CMP-FE6EDV	2025-07-09 15:49:48	5	pendiente	100.00	2025-07-09 19:49:48	2025-07-09 19:49:48
14	28	CMP-VNGJPV	2025-07-09 15:50:14	5	pendiente	100.00	2025-07-09 19:50:13	2025-07-09 19:50:13
15	29	CMP-9J4NVF	2025-07-09 15:59:35	5	pendiente	100.00	2025-07-09 19:59:34	2025-07-09 19:59:34
16	30	CMP-0HZRZW	2025-07-09 16:00:34	5	pendiente	100.00	2025-07-09 20:00:34	2025-07-09 20:00:34
17	31	CMP-XFP4PW	2025-07-09 16:01:03	5	pendiente	100.00	2025-07-09 20:01:03	2025-07-09 20:01:03
18	32	CMP-PHQXTG	2025-07-14 16:30:06	18	pendiente	100.00	2025-07-14 20:30:06	2025-07-14 20:30:06
19	33	CMP-IVIKR1	2025-10-07 05:17:50	1	pendiente	100.00	2025-10-07 09:17:50	2025-10-07 09:17:50
\.


--
-- Data for Name: det_mats; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.det_mats (id, reg_mat_civ_dma, lug_mat_civ_dma, fec_mat_civ_dma, lib_mat_civ_dma, par_mat_civ_dma, nom_test_1_dma, nom_test_2_dma, id_per_2, id_sac_1, created_at, updated_at, id_per_3) FROM stdin;
1	2	la paz	2010-10-10	2	2	danner	luciana	1	18	2025-05-16 05:05:44	2025-05-16 05:25:46	1
2	1	la paz	2001-02-10	1	1	\N	\N	1	19	2025-05-16 05:33:27	2025-05-16 05:33:27	1
3	2	la paz	2001-04-21	1	2	\N	\N	1	20	2025-05-16 05:42:23	2025-05-16 05:42:23	1
4	12	la pazz	2011-11-11	12	12	jhon12	luciana12	3	22	2025-05-16 06:02:29	2025-05-16 06:07:18	3
5	90a	la paz	2025-12-16	32x	12z	jhair diego alejandro pinto paco	mauricio sebastian vasquez guillen	5	23	2025-05-16 10:27:36	2025-05-16 10:27:36	4
\.


--
-- Data for Name: det_pads; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.det_pads (id, id_pad_1, id_sac_3, created_at, updated_at) FROM stdin;
1	3	6	2025-05-12 07:22:33	2025-05-12 07:22:33
2	4	6	2025-05-12 07:22:33	2025-05-12 07:22:33
3	5	7	2025-05-12 07:24:22	2025-05-12 07:24:22
4	6	7	2025-05-12 07:24:22	2025-05-12 07:24:22
5	7	8	2025-05-12 07:25:20	2025-05-12 07:25:20
6	8	8	2025-05-12 07:25:20	2025-05-12 07:25:20
7	9	9	2025-05-12 07:26:17	2025-05-12 07:26:17
8	10	9	2025-05-12 07:26:17	2025-05-12 07:26:17
9	11	1	2025-05-12 11:25:08	2025-05-12 11:25:08
10	12	1	2025-05-12 11:25:08	2025-05-12 11:25:08
11	13	10	2025-05-12 11:29:53	2025-05-12 11:29:53
12	14	10	2025-05-12 11:29:53	2025-05-12 11:29:53
13	15	11	2025-05-12 11:32:35	2025-05-12 11:32:35
14	16	12	2025-05-14 03:46:07	2025-05-14 03:46:07
15	17	12	2025-05-14 03:46:07	2025-05-14 03:46:07
16	18	13	2025-05-15 04:39:06	2025-05-15 04:39:06
17	19	13	2025-05-15 04:39:06	2025-05-15 04:39:06
18	20	14	2025-05-15 04:46:01	2025-05-15 04:46:01
19	21	14	2025-05-15 04:46:01	2025-05-15 04:46:01
20	22	15	2025-05-15 04:49:30	2025-05-15 04:49:30
21	23	15	2025-05-15 04:49:30	2025-05-15 04:49:30
22	24	16	2025-05-15 05:22:56	2025-05-15 05:22:56
23	25	16	2025-05-15 05:22:56	2025-05-15 05:22:56
32	34	18	2025-05-16 05:32:32	2025-05-16 05:32:32
33	35	18	2025-05-16 05:32:32	2025-05-16 05:32:32
36	38	19	2025-05-16 05:41:35	2025-05-16 05:41:35
37	39	19	2025-05-16 05:41:35	2025-05-16 05:41:35
38	40	20	2025-05-16 05:42:23	2025-05-16 05:42:23
39	41	20	2025-05-16 05:42:23	2025-05-16 05:42:23
42	44	22	2025-05-16 06:07:18	2025-05-16 06:07:18
43	45	22	2025-05-16 06:07:18	2025-05-16 06:07:18
46	48	24	2025-05-18 06:26:06	2025-05-18 06:26:06
47	49	24	2025-05-18 06:26:06	2025-05-18 06:26:06
48	50	25	2025-05-19 06:46:57	2025-05-19 06:46:57
49	51	25	2025-05-19 06:46:57	2025-05-19 06:46:57
50	52	26	2025-05-19 07:35:29	2025-05-19 07:35:29
51	53	26	2025-05-19 07:35:29	2025-05-19 07:35:29
52	54	27	2025-05-19 08:04:16	2025-05-19 08:04:16
53	55	27	2025-05-19 08:04:16	2025-05-19 08:04:16
54	56	28	2025-05-19 08:06:17	2025-05-19 08:06:17
55	57	28	2025-05-19 08:06:17	2025-05-19 08:06:17
56	58	29	2025-05-19 08:33:34	2025-05-19 08:33:34
57	59	29	2025-05-19 08:33:34	2025-05-19 08:33:34
58	60	23	2025-05-21 00:41:09	2025-05-21 00:41:09
59	61	23	2025-05-21 00:41:09	2025-05-21 00:41:09
60	62	35	2025-05-22 08:57:21	2025-05-22 08:57:21
61	63	35	2025-05-22 10:27:34	2025-05-22 10:27:34
62	64	36	2025-05-22 10:56:36	2025-05-22 10:56:36
63	65	40	2025-06-05 20:12:08	2025-06-05 20:12:08
64	66	40	2025-06-05 20:12:08	2025-06-05 20:12:08
65	67	41	2025-06-05 20:55:32	2025-06-05 20:55:32
66	68	41	2025-06-05 20:55:32	2025-06-05 20:55:32
67	69	44	2025-06-23 14:35:49	2025-06-23 14:35:49
68	70	44	2025-06-23 14:35:49	2025-06-23 14:35:49
\.


--
-- Data for Name: det_pars; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.det_pars (id, id_mie_3, id_par_1, created_at, updated_at) FROM stdin;
2	1	1	2025-05-15 08:18:29	2025-05-15 08:18:29
6	3	2	2025-05-18 10:09:20	2025-05-18 10:09:20
7	5	3	2025-05-18 10:09:31	2025-05-18 10:09:31
9	8	1	2025-05-18 11:27:16	2025-05-18 11:27:16
12	7	2	2025-05-18 11:36:23	2025-05-18 11:36:23
13	7	1	2025-05-19 07:14:18	2025-05-19 07:14:18
14	11	2	2025-05-22 10:25:52	2025-05-22 10:25:52
15	13	1	2025-05-22 14:16:18	2025-05-22 14:16:18
16	3	1	2025-05-22 22:15:10	2025-05-22 22:15:10
17	11	1	2025-05-23 16:30:56	2025-05-23 16:30:56
18	5	1	2025-05-24 13:08:41	2025-05-24 13:08:41
19	6	1	2025-06-08 11:25:32	2025-06-08 11:25:32
\.


--
-- Data for Name: det_usus; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.det_usus (id, id_mie_2, id_sac_2, created_at, updated_at) FROM stdin;
1	1	8	2025-05-12 07:25:20	2025-05-12 07:25:20
2	1	8	2025-05-12 07:25:20	2025-05-12 07:25:20
3	1	9	2025-05-12 07:26:17	2025-05-12 07:26:17
4	1	9	2025-05-12 07:26:17	2025-05-12 07:26:17
5	2	1	2025-05-12 10:44:43	2025-05-12 10:44:43
6	2	1	2025-05-12 10:44:43	2025-05-12 10:44:43
7	2	10	2025-05-12 11:29:53	2025-05-12 11:29:53
8	2	10	2025-05-12 11:29:53	2025-05-12 11:29:53
13	2	11	2025-05-12 11:43:42	2025-05-12 11:46:48
14	2	11	2025-05-12 11:43:42	2025-05-12 11:47:11
15	2	12	2025-05-14 03:46:07	2025-05-14 03:46:07
16	2	12	2025-05-14 03:46:07	2025-05-14 03:46:07
17	1	13	2025-05-15 04:39:06	2025-05-15 04:39:06
18	2	13	2025-05-15 04:39:06	2025-05-15 04:39:06
19	2	14	2025-05-15 04:46:01	2025-05-15 04:46:01
20	1	14	2025-05-15 04:46:01	2025-05-15 04:46:01
21	1	15	2025-05-15 04:49:30	2025-05-15 04:49:30
22	2	15	2025-05-15 04:49:30	2025-05-15 04:49:30
23	1	16	2025-05-15 05:22:56	2025-05-15 05:22:56
24	1	16	2025-05-15 05:22:56	2025-05-15 05:22:56
33	1	18	2025-05-16 05:32:32	2025-05-16 05:32:32
34	1	18	2025-05-16 05:32:32	2025-05-16 05:32:32
37	2	19	2025-05-16 05:41:35	2025-05-16 05:41:35
38	2	19	2025-05-16 05:41:35	2025-05-16 05:41:35
39	2	20	2025-05-16 05:42:23	2025-05-16 05:42:23
40	2	20	2025-05-16 05:42:23	2025-05-16 05:42:23
43	1	22	2025-05-16 06:07:18	2025-05-16 06:07:18
44	1	22	2025-05-16 06:07:18	2025-05-16 06:07:18
47	1	24	2025-05-18 06:26:06	2025-05-18 06:26:06
48	1	24	2025-05-18 06:26:06	2025-05-18 06:26:06
49	1	25	2025-05-19 06:46:57	2025-05-19 06:46:57
50	1	25	2025-05-19 06:46:57	2025-05-19 06:46:57
51	7	26	2025-05-19 07:35:29	2025-05-19 07:40:34
52	8	26	2025-05-19 07:35:29	2025-05-19 07:40:34
53	8	27	2025-05-19 08:04:16	2025-05-19 08:04:16
54	8	27	2025-05-19 08:04:16	2025-05-19 08:04:16
55	8	28	2025-05-19 08:06:17	2025-05-19 08:06:17
56	8	28	2025-05-19 08:06:17	2025-05-19 08:06:17
57	8	29	2025-05-19 08:33:34	2025-05-19 08:33:34
58	7	29	2025-05-19 08:33:34	2025-05-19 08:33:34
59	7	30	2025-05-20 07:44:04	2025-05-20 07:44:04
60	7	30	2025-05-20 07:44:04	2025-05-20 07:44:04
63	8	3	2025-05-20 08:56:22	2025-05-20 08:56:22
64	8	3	2025-05-20 08:56:22	2025-05-20 08:56:22
65	\N	31	2025-05-20 09:30:28	2025-05-20 09:30:28
66	\N	31	2025-05-20 09:30:28	2025-05-20 09:30:28
67	\N	32	2025-05-20 10:10:03	2025-05-20 10:10:03
68	\N	32	2025-05-20 10:10:03	2025-05-20 10:10:03
69	\N	33	2025-05-21 00:35:25	2025-05-21 00:35:25
70	\N	33	2025-05-21 00:35:25	2025-05-21 00:35:25
71	1	23	2025-05-21 00:41:09	2025-05-21 00:41:09
72	2	23	2025-05-21 00:41:09	2025-05-21 00:41:09
73	\N	34	2025-05-22 05:17:46	2025-05-22 05:17:46
74	\N	34	2025-05-22 05:17:46	2025-05-22 05:17:46
77	7	36	2025-05-22 10:56:36	2025-05-22 10:56:36
78	8	36	2025-05-22 10:56:36	2025-05-22 10:56:36
79	\N	37	2025-05-22 14:10:57	2025-05-22 14:10:57
80	\N	37	2025-05-22 14:10:57	2025-05-22 14:10:57
76	8	35	2025-05-22 08:57:21	2025-05-22 14:31:50
75	7	35	2025-05-22 08:57:21	2025-05-22 14:31:50
81	\N	38	2025-05-22 22:18:02	2025-05-22 22:18:02
82	\N	38	2025-05-22 22:18:02	2025-05-22 22:18:02
83	\N	39	2025-05-23 16:22:26	2025-05-23 16:22:26
84	\N	39	2025-05-23 16:22:26	2025-05-23 16:22:26
85	11	40	2025-06-05 20:12:08	2025-06-05 20:12:08
86	8	40	2025-06-05 20:12:08	2025-06-05 20:12:08
87	11	41	2025-06-05 20:55:32	2025-06-05 20:55:32
88	7	41	2025-06-05 20:55:32	2025-06-05 20:55:32
61	11	2	2025-05-20 08:53:00	2025-06-05 20:57:03
62	7	2	2025-05-20 08:53:00	2025-06-05 20:57:03
89	11	42	2025-06-08 15:27:32	2025-06-08 15:27:32
90	8	42	2025-06-08 15:27:32	2025-06-08 15:27:32
91	8	43	2025-06-12 21:32:33	2025-06-12 21:32:33
92	8	43	2025-06-12 21:32:33	2025-06-12 21:32:33
93	8	44	2025-06-23 14:35:49	2025-06-23 14:35:49
94	7	44	2025-06-23 14:35:49	2025-06-23 14:35:49
95	11	45	2025-06-23 14:42:11	2025-06-23 14:42:11
96	7	45	2025-06-23 14:42:11	2025-06-23 14:42:11
97	11	46	2025-06-24 16:39:24	2025-06-24 16:39:24
98	8	46	2025-06-24 16:39:24	2025-06-24 16:39:24
\.


--
-- Data for Name: documentos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.documentos (id, url_doc, nom_doc, created_at, updated_at, id_sacramento, tipo_documento, descripcion, estado, fecha_entrega, observaciones, id_usu_4, id_usu_5, id_usu_6, codigo) FROM stdin;
10	documentos/bautizo16/certificado_nacimiento16.pdf	Certificado de nacimiento	2025-05-15 05:22:56	2025-05-15 06:23:24	16	certificado_nacimiento	\N	recibido	2025-05-15	\N	\N	\N	\N	\N
9	documentos/bautizo16/certificado_padrinos16.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-15 05:22:56	2025-05-15 23:04:42	16	certificado_padrinos	\N	recibido	2025-05-15	\N	\N	\N	\N	\N
11	\N	Fotocopia de Cédula de Identidad del esposo	2025-05-16 10:27:36	2025-05-16 10:27:36	23	ci_esposo	\N	pendiente	\N	\N	\N	\N	\N	\N
12	\N	Fotocopia de Cédula de Identidad de la esposa	2025-05-16 10:27:36	2025-05-16 10:27:36	23	ci_esposa	\N	pendiente	\N	\N	\N	\N	\N	\N
13	\N	Certificado de nacimiento del esposo	2025-05-16 10:27:36	2025-05-16 10:27:36	23	nacimiento_esposo	\N	pendiente	\N	\N	\N	\N	\N	\N
14	\N	Certificado de nacimiento de la esposa	2025-05-16 10:27:36	2025-05-16 10:27:36	23	nacimiento_esposa	\N	pendiente	\N	\N	\N	\N	\N	\N
15	\N	Certificado de bautizo del esposo	2025-05-16 10:27:36	2025-05-16 10:27:36	23	bautizo_esposo	\N	pendiente	\N	\N	\N	\N	\N	\N
16	\N	Certificado de bautizo de la esposa	2025-05-16 10:27:36	2025-05-16 10:27:36	23	bautizo_esposa	\N	pendiente	\N	\N	\N	\N	\N	\N
6	documentos/bautizo16/carnet16.pdf	Carnet	2025-05-15 05:22:56	2025-05-15 05:58:48	16	carnet	\N	aprobado	2025-05-15	\N	\N	\N	\N	\N
17	\N	Fotocopia de C.I. de los padrinos	2025-05-16 10:27:36	2025-05-16 10:27:36	23	ci_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
5	documentos/Bautizos/bautizo15/documentos/682716768c010.pdf	Certificado de nacimiento	2025-05-15 04:49:30	2025-05-16 10:41:59	15	certificado_nacimiento	\N	recibido	\N	\N	\N	\N	\N	\N
4	Bautizos/bautizo15/documentos/oQPkBvnz5gPHxJDrERQutZKEXBZm8iSOmg71IFAs.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-15 04:49:30	2025-05-16 10:47:35	15	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
3	documentos/Bautizos/bautizo15/documentos/n6Hdq6LwKnpOxudh6tIPRngfyTVwBjlsSoVJdFmC.pdf	Carnet de la madrina	2025-05-15 04:49:30	2025-05-16 10:49:24	15	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
7	documentos/Bautizos/bautizo16/documentos/0WTbZkD4pa1V3HA460kYpMZW9QDhtknhGZd9YwbP.pdf	Carnet del padrino	2025-05-15 05:22:56	2025-05-16 10:50:26	16	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
2	documentos/Bautizos/bautizo15/documentos/xoeEbtxn6aqOQQq41pMBZsbkVB56X1XJzUNPkf10.pdf	Carnet del padrino	2025-05-15 04:49:30	2025-05-16 10:51:21	15	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
18	documentos/Matrimonios/matrimonio23/documentos/UdVuMckp2yO2aKwbiRv6HnWK4t94dKNdj4IRyNqj.pdf	Formulario de solicitud de matrimonio	2025-05-16 10:27:36	2025-05-16 10:54:52	23	formulario_matrimonio	\N	recibido	\N	\N	\N	\N	\N	\N
1	documentos/Bautizos/bautizo15/documentos/vz4dbrnJ5zHj9OR55B32ItEJzChncsqYQPtvaiM7.pdf	Carnet	2025-05-15 04:49:30	2025-05-16 10:55:12	15	carnet	\N	recibido	\N	\N	\N	\N	\N	\N
19	\N	Carnet	2025-05-18 06:26:06	2025-05-18 06:26:06	24	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
20	\N	Carnet del padrino	2025-05-18 06:26:06	2025-05-18 06:26:06	24	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
21	\N	Carnet de la madrina	2025-05-18 06:26:06	2025-05-18 06:26:06	24	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
22	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-18 06:26:06	2025-05-18 06:26:06	24	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
23	\N	Certificado de nacimiento	2025-05-18 06:26:06	2025-05-18 06:26:06	24	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
24	\N	Carnet	2025-05-19 06:46:57	2025-05-19 06:46:57	25	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
25	\N	Carnet del padrino	2025-05-19 06:46:57	2025-05-19 06:46:57	25	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
8	documentos/bautizo16/carnet_madrina16.pdf	Carnet de la madrina	2025-05-15 05:22:56	2025-05-15 06:19:28	16	carnet_madrina	\N	rechazado	2025-05-15	\N	\N	\N	\N	\N
26	\N	Carnet de la madrina	2025-05-19 06:46:57	2025-05-19 06:46:57	25	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
27	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-19 06:46:57	2025-05-19 06:46:57	25	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
28	\N	Certificado de nacimiento	2025-05-19 06:46:57	2025-05-19 06:46:57	25	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
29	\N	Carnet	2025-05-19 07:35:29	2025-05-19 07:35:29	26	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
30	\N	Carnet del padrino	2025-05-19 07:35:29	2025-05-19 07:35:29	26	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
31	\N	Carnet de la madrina	2025-05-19 07:35:29	2025-05-19 07:35:29	26	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
32	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-19 07:35:29	2025-05-19 07:35:29	26	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
33	\N	Certificado de nacimiento	2025-05-19 07:35:29	2025-05-19 07:35:29	26	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
34	\N	Carnet	2025-05-19 08:04:16	2025-05-19 08:04:16	27	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
35	\N	Carnet del padrino	2025-05-19 08:04:16	2025-05-19 08:04:16	27	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
36	\N	Carnet de la madrina	2025-05-19 08:04:16	2025-05-19 08:04:16	27	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
37	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-19 08:04:16	2025-05-19 08:04:16	27	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
38	\N	Certificado de nacimiento	2025-05-19 08:04:16	2025-05-19 08:04:16	27	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
39	\N	Carnet	2025-05-19 08:06:17	2025-05-19 08:06:17	28	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
40	\N	Carnet del padrino	2025-05-19 08:06:17	2025-05-19 08:06:17	28	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
41	\N	Carnet de la madrina	2025-05-19 08:06:17	2025-05-19 08:06:17	28	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
42	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-19 08:06:17	2025-05-19 08:06:17	28	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
43	\N	Certificado de nacimiento	2025-05-19 08:06:17	2025-05-19 08:06:17	28	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
44	\N	Carnet	2025-05-19 08:33:34	2025-05-19 08:33:34	29	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
45	\N	Carnet del padrino	2025-05-19 08:33:34	2025-05-19 08:33:34	29	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
46	\N	Carnet de la madrina	2025-05-19 08:33:34	2025-05-19 08:33:34	29	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
47	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-19 08:33:34	2025-05-19 08:33:34	29	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
48	\N	Certificado de nacimiento	2025-05-19 08:33:34	2025-05-19 08:33:34	29	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
49	\N	Carnet	2025-05-20 09:30:28	2025-05-20 09:30:28	31	carnet	\N	pendiente	\N	\N	\N	\N	\N	\N
50	\N	Carnet del padrino	2025-05-20 09:30:28	2025-05-20 09:30:28	31	carnet_padrino	\N	pendiente	\N	\N	\N	\N	\N	\N
51	\N	Carnet de la madrina	2025-05-20 09:30:28	2025-05-20 09:30:28	31	carnet_madrina	\N	pendiente	\N	\N	\N	\N	\N	\N
52	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-20 09:30:28	2025-05-20 09:30:28	31	certificado_padrinos	\N	pendiente	\N	\N	\N	\N	\N	\N
53	\N	Certificado de nacimiento	2025-05-20 09:30:28	2025-05-20 09:30:28	31	certificado_nacimiento	\N	pendiente	\N	\N	\N	\N	\N	\N
81	documentos/Bautizos/bautizo39/documentos/u9zwIGhU1IVeEuo5VOqmWR4nndmUt6BMSmYkbx4e.pdf	Carnet de la madrina	2025-05-23 16:22:26	2025-05-26 10:52:14	39	carnet_madrina	\N	recibido	2025-05-26	bien	1	15	1	DOC-6830A0C20A8DC
56	documentos/Bautizos/bautizo32/documentos/2JYIvAft4grG8zUbZvEJngjzAdtIR7BlucqXGwDu.pdf	Carnet de la madrina	2025-05-20 10:10:03	2025-05-26 14:05:51	32	carnet_madrina	\N	recibido	2025-05-26	\N	1	5	5	DOC-682C54FBDCC36
68	\N	Certificado de nacimiento	2025-05-22 05:17:46	2025-05-26 14:13:32	34	certificado_nacimiento	\N	pendiente	\N	\N	1	5	\N	DOC-682EB37A526BB
57	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-20 10:10:03	2025-05-20 10:45:21	32	certificado_padrinos	\N	pendiente	\N	\N	1	5	\N	DOC-682C54FBDCC36
58	\N	Certificado de nacimiento	2025-05-20 10:10:03	2025-05-20 10:45:21	32	certificado_nacimiento	\N	pendiente	\N	\N	1	5	\N	DOC-682C54FBDCC36
65	\N	Carnet del padrino	2025-05-22 05:17:46	2025-05-22 05:19:08	34	carnet_padrino	\N	pendiente	\N	\N	1	5	\N	DOC-682EB37A526BB
55	documentos/T4RQhb41AcBZoRMymmA5HTbO8iV6QdpFZmTNdM5E.pdf	Carnet del padrino	2025-05-20 10:10:03	2025-05-21 00:32:59	32	carnet_padrino	\N	aprobado	2025-05-20	\N	1	5	5	DOC-682C54FBDCC36
66	\N	Carnet de la madrina	2025-05-22 05:17:46	2025-05-22 05:19:08	34	carnet_madrina	\N	pendiente	\N	\N	1	5	\N	DOC-682EB37A526BB
60	\N	Carnet del padrino	2025-05-21 00:35:25	2025-05-21 00:37:01	33	carnet_padrino	\N	pendiente	\N	\N	1	9	\N	DOC-682D1FCD9676E
61	\N	Carnet de la madrina	2025-05-21 00:35:25	2025-05-21 00:37:01	33	carnet_madrina	\N	pendiente	\N	\N	1	9	\N	DOC-682D1FCD9676E
63	\N	Certificado de nacimiento	2025-05-21 00:35:25	2025-05-21 00:37:01	33	certificado_nacimiento	\N	pendiente	\N	\N	1	9	\N	DOC-682D1FCD9676E
54	documentos/HAps82P3nt3CyxrGXwJE4wMUyFluVANO56oKyTb0.pdf	Carnet	2025-05-20 10:10:03	2025-05-26 15:14:28	32	carnet	\N	aprobado	2025-05-24	\N	1	5	5	DOC-682C54FBDCC36
59	documentos/wNn337TLHEkmOhEpydebnua0Wd0q7lP4VDHoYqfM.pdf	Carnet	2025-05-21 00:35:25	2025-05-21 00:46:18	33	carnet	\N	rechazado	2025-05-21	\N	1	9	9	DOC-682D1FCD9676E
62	documentos/kdIjlxYCMlL1PhG39RFiRXSyRX247pDa5S0p2w5V.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-21 00:35:25	2025-05-21 00:46:20	33	certificado_padrinos	\N	aprobado	2025-05-21	\N	1	9	9	DOC-682D1FCD9676E
67	documentos/RUYPuuWhe7hS0CzXzJnfkVVOoF4x4Jg02uvDOObg.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-22 05:17:46	2025-05-22 11:17:29	34	certificado_padrinos	\N	recibido	2025-05-22	\N	1	5	5	DOC-682EB37A526BB
69	\N	Carnet	2025-05-22 14:10:57	2025-05-22 14:12:42	37	carnet	\N	pendiente	\N	\N	1	5	\N	DOC-682F307146561
70	\N	Carnet del padrino	2025-05-22 14:10:57	2025-05-22 14:12:42	37	carnet_padrino	\N	pendiente	\N	\N	1	5	\N	DOC-682F307146561
71	\N	Carnet de la madrina	2025-05-22 14:10:57	2025-05-22 14:12:42	37	carnet_madrina	\N	pendiente	\N	\N	1	5	\N	DOC-682F307146561
72	documentos/ub5iYNJ5JzmcQNGVASKduvQdra24f8Z2zDngFrAL.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-22 14:10:57	2025-05-22 14:16:52	37	certificado_padrinos	\N	rechazado	2025-05-22	\N	1	5	12	DOC-682F307146561
73	\N	Certificado de nacimiento	2025-05-22 14:10:57	2025-05-26 15:12:59	37	certificado_nacimiento	\N	pendiente	\N	\N	1	5	\N	DOC-682F307146561
75	\N	Carnet del padrino	2025-05-22 22:18:02	2025-05-22 22:19:37	38	carnet_padrino	\N	pendiente	\N	\N	1	14	\N	DOC-682FA29AC77CE
74	\N	Carnet	2025-05-22 22:18:02	2025-05-22 22:19:37	38	carnet	\N	pendiente	\N	\N	1	14	\N	DOC-682FA29AC77CE
76	\N	Carnet de la madrina	2025-05-22 22:18:02	2025-05-22 22:19:37	38	carnet_madrina	\N	pendiente	\N	\N	1	14	\N	DOC-682FA29AC77CE
77	\N	Certificado de matrimonio o confirmación de los padrinos	2025-05-22 22:18:02	2025-05-22 22:19:37	38	certificado_padrinos	\N	pendiente	\N	\N	1	14	\N	DOC-682FA29AC77CE
78	documentos/NXyC9HZ02p7C8H6JpiMi72C3dpS1ptOXmBwiuNfW.pdf	Certificado de nacimiento	2025-05-22 22:18:02	2025-05-22 22:20:11	38	certificado_nacimiento	\N	rechazado	2025-05-22	\N	1	14	14	DOC-682FA29AC77CE
80	\N	Carnet del padrino	2025-05-23 16:22:26	2025-05-23 16:26:18	39	carnet_padrino	\N	pendiente	\N	\N	1	15	\N	DOC-6830A0C20A8DC
79	documentos/YBaVdBbGGiwom5seGvvTlxdhGpAg6eUGxCfebxVr.pdf	Carnet	2025-05-23 16:22:26	2025-05-23 16:27:14	39	carnet	\N	rechazado	2025-05-23	\N	1	15	15	DOC-6830A0C20A8DC
83	documentos/Bautizos/bautizo39/documentos/AD3OoEx8Pw9u1UyDWZU6dxCbDquzomtk1gNsDZYz.pdf	Certificado de nacimiento	2025-05-23 16:22:26	2025-05-25 10:56:31	39	certificado_nacimiento	\N	recibido	\N	\N	1	15	\N	DOC-6830A0C20A8DC
82	documentos/Bautizos/bautizo39/documentos/FVuZbCoTH3TcdmGiGeIEvMIpLCPVYnSDNHdclVqG.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-05-23 16:22:26	2025-05-25 11:13:16	39	certificado_padrinos	\N	recibido	2025-05-25	muy mal	1	15	1	DOC-6830A0C20A8DC
64	\N	Carnet	2025-05-22 05:17:46	2025-05-26 14:11:18	34	carnet	\N	pendiente	\N	\N	1	5	\N	DOC-682EB37A526BB
87	\N	Certificado de matrimonio o confirmación de los padrinos	2025-06-08 15:27:32	2025-06-08 15:28:10	42	certificado_padrinos	\N	pendiente	\N	\N	1	17	\N	DOC-6845ABE4AB0C9
86	\N	Carnet de la madrina	2025-06-08 15:27:32	2025-06-08 15:28:10	42	carnet_madrina	\N	pendiente	\N	\N	1	17	\N	DOC-6845ABE4AB0C9
85	\N	Carnet del padrino	2025-06-08 15:27:32	2025-06-08 15:28:10	42	carnet_padrino	\N	pendiente	\N	\N	1	17	\N	DOC-6845ABE4AB0C9
84	documentos/Bautizos/bautizo42/documentos/5E6MtVDgYZ80aA3AqeUwvkDF3d6DNrhT2r0T5cMa.pdf	Carnet	2025-06-08 15:27:32	2025-06-08 15:29:07	42	carnet	\N	aprobado	2025-06-08	\N	1	17	1	DOC-6845ABE4AB0C9
88	documentos/Bautizos/bautizo42/documentos/Li0M6MvaiyTrGIjCWJFRllsWcCPl1D42FWXH3uBt.pdf	Certificado de nacimiento	2025-06-08 15:27:32	2025-06-08 15:29:09	42	certificado_nacimiento	\N	rechazado	2025-06-08	\N	1	17	17	DOC-6845ABE4AB0C9
89	\N	Carnet	2025-06-12 21:32:33	2025-06-12 21:32:33	43	carnet	\N	pendiente	\N	\N	3	\N	\N	DOC-684B477186A87
90	\N	Carnet del padrino	2025-06-12 21:32:33	2025-06-12 21:32:33	43	carnet_padrino	\N	pendiente	\N	\N	3	\N	\N	DOC-684B477186A87
91	\N	Carnet de la madrina	2025-06-12 21:32:33	2025-06-12 21:32:33	43	carnet_madrina	\N	pendiente	\N	\N	3	\N	\N	DOC-684B477186A87
92	\N	Certificado de matrimonio o confirmación de los padrinos	2025-06-12 21:32:33	2025-06-12 21:32:33	43	certificado_padrinos	\N	pendiente	\N	\N	3	\N	\N	DOC-684B477186A87
93	\N	Certificado de nacimiento	2025-06-12 21:32:33	2025-06-12 21:32:33	43	certificado_nacimiento	\N	pendiente	\N	\N	3	\N	\N	DOC-684B477186A87
98	\N	Certificado de nacimiento	2025-06-23 14:42:11	2025-06-23 14:42:56	45	certificado_nacimiento	\N	pendiente	\N	\N	1	14	\N	DOC-685967C3ABD5A
103	\N	Certificado de nacimiento	2025-06-24 16:39:24	2025-06-24 16:40:15	46	certificado_nacimiento	\N	pendiente	\N	\N	1	14	\N	DOC-685AD4BCD023E
96	\N	Carnet de la madrina	2025-06-23 14:42:11	2025-06-23 14:42:56	45	carnet_madrina	\N	pendiente	\N	\N	1	14	\N	DOC-685967C3ABD5A
95	\N	Carnet del padrino	2025-06-23 14:42:11	2025-06-23 14:42:56	45	carnet_padrino	\N	pendiente	\N	\N	1	14	\N	DOC-685967C3ABD5A
94	\N	Carnet	2025-06-23 14:42:11	2025-06-23 14:42:56	45	carnet	\N	pendiente	\N	\N	1	14	\N	DOC-685967C3ABD5A
101	\N	Carnet de la madrina	2025-06-24 16:39:24	2025-06-24 16:40:15	46	carnet_madrina	\N	pendiente	\N	\N	1	14	\N	DOC-685AD4BCD023E
97	documentos/Bautizos/bautizo45/documentos/AYNaEkRnPoCye12dAD7u2njH6jN8ZU3cjwJIfErh.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-06-23 14:42:11	2025-06-23 14:45:22	45	certificado_padrinos	\N	rechazado	2025-06-23	\N	1	14	14	DOC-685967C3ABD5A
100	\N	Carnet del padrino	2025-06-24 16:39:24	2025-06-24 16:40:15	46	carnet_padrino	\N	pendiente	\N	\N	1	14	\N	DOC-685AD4BCD023E
99	\N	Carnet	2025-06-24 16:39:24	2025-06-24 16:40:15	46	carnet	\N	pendiente	\N	\N	1	14	\N	DOC-685AD4BCD023E
102	documentos/Bautizos/bautizo46/documentos/XPtngrf9RNeRTkbhUAL1lskIV8D9huOsDJHratAR.pdf	Certificado de matrimonio o confirmación de los padrinos	2025-06-24 16:39:24	2025-06-24 16:41:29	46	certificado_padrinos	\N	aprobado	2025-06-24	\N	1	14	14	DOC-685AD4BCD023E
\.


--
-- Data for Name: eventos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.eventos (id, tipo_eve, id_usu_3, created_at, updated_at, fecha_eve, hora_eve, estado, detalle, id_par_3) FROM stdin;
1	Misa de Salud	1	2025-05-21 06:43:09	2025-05-21 07:39:37	2025-05-22	21:00:00	pendiente	ha	3
2	Misa de Difuntos	5	2025-05-21 06:53:43	2025-05-21 08:31:09	2025-05-23	13:00:00	aprobado	hola	1
3	Misa Dominical	1	2025-05-21 08:41:09	2025-05-21 08:41:09	2025-05-23	18:00:00	pendiente	\N	2
4	Misa de Fiesta Patronal	5	2025-05-21 08:43:27	2025-05-22 05:07:57	2025-05-24	09:00:00	aprobado	\N	1
6	Misa de Difuntos	1	2025-05-22 13:05:33	2025-05-22 13:05:33	2025-05-24	07:00:00	pendiente	\N	1
7	Misa de Salud	1	2025-05-22 13:06:52	2025-05-22 13:06:52	2025-05-25	10:00:00	pendiente	\N	1
8	Misa de Acción de Gracias	12	2025-05-22 14:04:45	2025-05-22 14:07:03	2025-05-27	12:00:00	aprobado	A devoción de la virgen de Gran Poder	2
5	Misa de Aniversario	5	2025-05-21 08:44:04	2025-05-22 21:13:20	2025-05-23	10:00:00	rechazado	\N	1
9	Misa de Bautizo	1	2025-05-29 16:28:45	2025-05-29 16:28:45	2025-05-29	13:00:00	pendiente	dawda	\N
11	Misa de Difuntos	5	2025-06-05 20:49:57	2025-06-05 20:52:04	2025-06-07	21:00:00	aprobado	misa	1
10	Misa de Acción de Gracias	5	2025-06-05 20:44:01	2025-06-05 20:52:11	2025-06-06	08:00:00	rechazado	quiero una misa de difunto para mi padre ramiro vasquez	1
12	Misa de Bodas	1	2025-06-08 15:29:39	2025-06-08 15:29:39	2025-06-09	08:00:00	aprobado	misa especial	1
13	Misa de Bautizo	17	2025-06-08 15:29:58	2025-06-08 15:30:21	2025-06-10	08:00:00	rechazado	misa para mi hijo	1
14	Misa de Bautizo	5	2025-06-12 19:58:10	2025-06-12 19:58:10	2025-06-13	08:00:00	pendiente	quiero bautizar a mi hijo rafael de dos años	1
16	Misa de Difuntos	5	2025-06-12 20:06:37	2025-06-12 20:06:37	2025-06-13	09:00:00	pendiente	hola	2
17	Misa de Acción de Gracias	5	2025-06-12 20:10:45	2025-06-12 20:10:45	2025-06-13	12:00:00	pendiente	hola	3
19	Misa de Bodas	5	2025-06-12 20:18:42	2025-06-12 20:18:42	2025-06-13	16:00:00	pendiente	hola	4
15	Misa de Bautizo	5	2025-06-12 20:06:06	2025-06-12 20:19:15	2025-06-13	10:00:00	pendiente	quiero bautizar a mi hijo rafael de dos años	1
18	Misa de Acción de Gracias	5	2025-06-12 20:11:56	2025-06-12 20:19:30	2025-06-13	11:00:00	pendiente	hola	3
20	Misa Dominical	5	2025-06-12 20:19:52	2025-06-12 20:19:52	2025-06-14	13:00:00	pendiente	misa normal	1
21	Misa de Acción de Gracias	5	2025-06-12 20:27:37	2025-06-12 20:27:37	2025-06-14	14:00:00	pendiente	hola	4
22	Misa de Acción de Gracias	5	2025-06-12 20:30:03	2025-06-12 20:30:03	2025-06-14	15:00:00	pendiente	jola	1
23	Misa de Bodas	5	2025-06-12 21:26:30	2025-06-12 21:26:30	2025-06-14	19:00:00	pendiente	me voy a casar con maria eugenia	2
25	Misa Dominical	14	2025-06-23 14:46:37	2025-06-23 14:46:37	2025-06-25	07:00:00	pendiente	QUIERO UNA MISA	1
24	Misa Dominical	14	2025-06-23 14:46:37	2025-06-23 14:47:15	2025-06-25	07:00:00	aprobado	QUIERO UNA MISA	1
26	Misa de Difuntos	14	2025-06-24 16:42:32	2025-06-24 16:43:29	2025-06-26	09:00:00	aprobado	misa para mi padre	1
27	Misa de Acción de Gracias	5	2025-07-09 19:49:48	2025-07-09 19:49:48	2025-07-10	09:00:00	pendiente	misa porfavor	1
28	Misa de Difuntos	5	2025-07-09 19:50:13	2025-07-09 19:50:13	2025-07-10	10:00:00	pendiente	misa	2
29	Misa de Difuntos	5	2025-07-09 19:59:34	2025-07-09 19:59:34	2025-07-11	11:00:00	pendiente	hola	1
30	Misa de Acción de Gracias	5	2025-07-09 20:00:34	2025-07-09 20:00:34	2025-07-11	12:00:00	pendiente	hola	1
31	Misa de Difuntos	5	2025-07-09 20:01:03	2025-07-09 20:01:03	2025-07-09	16:00:00	pendiente	ha	1
32	Misa de Difuntos	18	2025-07-14 20:30:06	2025-07-14 20:30:06	2025-07-22	17:00:00	pendiente	+Silvio Rojas	1
33	Misa de Difuntos	1	2025-10-07 09:17:50	2025-10-07 09:17:50	2025-10-08	08:00:00	pendiente	dsa	1
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: libros; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.libros (id, num_lib_lib, num_pag_lib, num_par_lib, id_sac_4, created_at, updated_at) FROM stdin;
1	1	1	1	7	2025-05-12 07:24:22	2025-05-12 07:24:22
2	1	1	1	8	2025-05-12 07:25:20	2025-05-12 07:25:20
3	1	1	2	9	2025-05-12 07:26:17	2025-05-12 07:26:17
4	1	1	1	1	2025-05-12 10:44:43	2025-05-12 10:44:43
5	1	1	5	10	2025-05-12 11:29:53	2025-05-12 11:29:53
6	1	1	6	11	2025-05-12 11:32:35	2025-05-12 11:32:35
7	1	1	8	12	2025-05-14 03:46:07	2025-05-14 03:46:07
8	1	1	9	13	2025-05-15 04:39:06	2025-05-15 04:39:06
9	1	1	10	14	2025-05-15 04:46:01	2025-05-15 04:46:01
10	1	1	11	15	2025-05-15 04:49:30	2025-05-15 04:49:30
11	1	1	12	16	2025-05-15 05:22:56	2025-05-15 05:22:56
12	1	1	1	17	2025-05-16 04:46:06	2025-05-16 04:46:06
13	1	1	1	18	2025-05-16 05:05:44	2025-05-16 05:25:14
14	1	1	1	19	2025-05-16 05:33:27	2025-05-16 05:33:27
15	1	11	1	20	2025-05-16 05:42:23	2025-05-16 05:42:23
16	1	11	1	21	2025-05-16 05:48:57	2025-05-16 05:48:57
17	111	111	111	22	2025-05-16 06:02:29	2025-05-16 06:07:18
18	1	2	3	23	2025-05-16 10:27:36	2025-05-16 10:27:36
19	1	2	1	24	2025-05-18 06:26:06	2025-05-18 06:26:06
20	1	2	3	25	2025-05-19 06:46:57	2025-05-19 06:46:57
21	1	2	2	26	2025-05-19 07:35:29	2025-05-19 07:35:29
22	2	2	2	27	2025-05-19 08:04:16	2025-05-19 08:04:16
23	2	2	2	28	2025-05-19 08:06:17	2025-05-19 08:06:17
24	2	2	1	29	2025-05-19 08:33:34	2025-05-19 08:33:34
25	1	1	1	30	2025-05-20 07:44:04	2025-05-20 07:44:04
26	1	1	1	2	2025-05-20 08:53:00	2025-05-20 08:53:00
27	3	3	3	3	2025-05-20 08:56:22	2025-05-20 08:56:22
28	\N	\N	\N	31	2025-05-20 09:30:28	2025-05-20 09:30:28
29	\N	\N	\N	32	2025-05-20 10:10:03	2025-05-20 10:10:03
30	\N	\N	\N	33	2025-05-21 00:35:25	2025-05-21 00:35:25
31	\N	\N	\N	34	2025-05-22 05:17:46	2025-05-22 05:17:46
32	1	1	1	35	2025-05-22 08:57:21	2025-05-22 08:57:21
33	1	1	1	36	2025-05-22 10:56:36	2025-05-22 10:56:36
34	\N	\N	\N	37	2025-05-22 14:10:57	2025-05-22 14:10:57
35	\N	\N	\N	38	2025-05-22 22:18:02	2025-05-22 22:18:02
36	\N	\N	\N	39	2025-05-23 16:22:26	2025-05-23 16:22:26
37	1	1	2	40	2025-06-05 20:12:08	2025-06-05 20:12:08
38	3	1	2	41	2025-06-05 20:55:32	2025-06-05 20:55:32
39	\N	\N	\N	42	2025-06-08 15:27:32	2025-06-08 15:27:32
40	\N	\N	\N	43	2025-06-12 21:32:33	2025-06-12 21:32:33
41	3	3	4	44	2025-06-23 14:35:49	2025-06-23 14:35:49
42	\N	\N	\N	45	2025-06-23 14:42:11	2025-06-23 14:42:11
43	\N	\N	\N	46	2025-06-24 16:39:24	2025-06-24 16:39:24
\.


--
-- Data for Name: miembros; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.miembros (id, nom_mie, ape_pat_mie, ape_mat_mie, cel_mie, carnet_mie, foto_mie, created_at, updated_at) FROM stdin;
1	JHAIR DIEGO ALEJANDRO1	PINTO	PACO	72503228	13736071	\N	2025-05-10 10:14:10	2025-05-11 06:41:06
2	Mauricio	Vasquez	Guillen	75963221	98574123	\N	2025-05-12 10:35:32	2025-05-12 10:35:32
3	Duglas Brian	Aliaga	Quisbert	79854236	\N	\N	2025-05-15 01:34:09	2025-05-15 01:34:09
4	Maria Jose Nicole	Ortega	villca	69797134	\N	\N	2025-05-17 16:49:33	2025-05-17 16:49:33
5	Mauricio Sebastian	Vasquez	Guillen	75353124	\N	\N	2025-05-18 05:27:51	2025-05-18 05:27:51
6	rafael alejandro	quisbert	guarachi	75412448	\N	\N	2025-05-18 05:30:32	2025-05-18 05:30:32
7	carlos	pinto	quenta	72503228	98574123	\N	2025-05-18 11:10:15	2025-05-18 11:10:15
8	jhosep anderson	pinto	paco	63199002	14512478	\N	2025-05-18 11:26:57	2025-05-18 11:26:57
9	mauricio sebastian	vasquez	guillen	73731569	\N	\N	2025-05-21 00:36:42	2025-05-21 00:36:42
10	Oscar Gabriel	Rocha	Troche	71465214	\N	\N	2025-05-22 00:47:30	2025-05-22 00:47:30
11	Cristopher Sergio	Rodriguez	Villa	74583265	15463652	\N	2025-05-22 10:25:31	2025-05-22 10:25:31
12	Marcelo	Sepulveda	Mariaca	70136754	\N	\N	2025-05-22 14:00:27	2025-05-22 14:00:27
13	Saul	Mamani	Chavarria	70726768	5538023	\N	2025-05-22 14:05:38	2025-05-22 14:05:38
14	Estela Estrella	Guayta	Choque	78737218	\N	\N	2025-05-22 20:37:34	2025-05-22 20:37:34
15	Maria José Nicole	Ortega	Villca	69797134	\N	\N	2025-05-23 16:18:48	2025-05-23 16:18:48
16	Sarah Lucy	Machaca	Arandia	76558441	\N	\N	2025-05-26 11:07:03	2025-05-26 11:07:03
17	alexis	mamani	arandia	74584112	\N	\N	2025-06-08 15:17:05	2025-06-08 15:17:05
18	Andrés Gastón	Álvarez	Castro	69969303	\N	\N	2025-07-14 20:22:36	2025-07-14 20:22:36
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_05_10_055516_create_personas_table	1
5	2025_05_10_055945_create_parroquias_table	1
6	2025_05_10_060135_create_padrinos_table	1
7	2025_05_10_060318_create_sacramentos_table	1
8	2025_05_10_060651_create_det_pads_table	1
9	2025_05_10_061156_create_det_mats_table	1
10	2025_05_10_061516_create_libros_table	1
11	2025_05_10_061550_create_notas_table	1
12	2025_05_10_061621_create_documentos_table	1
13	2025_05_10_061712_create_rols_table	1
14	2025_05_10_062012_create_miembros_table	1
15	2025_05_10_062044_create_usuarios_table	1
16	2025_05_10_062045_create_comprobantes_table	1
17	2025_05_10_062254_create_certificados_table	1
18	2025_05_10_062325_create_eventos_table	1
19	2025_05_10_062726_create_det_usus_table	1
20	2025_05_10_062850_create_det_pars_table	1
21	2025_05_11_050633_add_coordenadas_to_parroquias_table	2
22	2025_05_11_082045_add_remember_token_to_usuarios_table	3
23	2025_05_15_041815_update_documentos_table_with_sacramento_and_fields	4
24	2025_05_16_050121_add_id_per_3_to_det_mats_table	5
25	2025_05_18_085602_create_capillas_table	6
26	2025_05_18_085720_add_id_capilla_to_parroquias_table	6
27	2025_05_20_062259_add_usuarios_to_documentos_table	7
28	2025_05_20_063853_add_id_subido_por_to_documentos_table	8
29	2025_05_20_095846_add_codigo_to_documentos_table	9
30	2025_05_21_053004_update_eventos_table	10
31	2025_06_12_194059_create_comprobantes_evento_table	11
32	2025_06_12_200828_update_foreign_key_generado_por_in_comprobantes_evento	12
\.


--
-- Data for Name: notas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.notas (id, desc_not, tipo_not, id_sac_5, created_at, updated_at) FROM stdin;
1	Amilcar se caso con tal Maria ayer en el santuario jesus del gran poder	marginal	16	2025-05-15 09:11:46	2025-05-15 09:11:46
5	hola	marginal	15	2025-05-15 10:17:13	2025-05-15 10:17:13
8	holaaafssaa	marginal	16	2025-05-15 10:32:44	2025-05-15 11:26:56
15	holaaaaa	marginal	16	2025-05-15 23:05:33	2025-05-15 23:05:40
16	esta persona si se caso	marginal	35	2025-05-22 09:08:10	2025-05-22 09:08:10
20	SE CASO EN GRAN PODER	marginal	8	2025-06-23 14:44:03	2025-06-23 14:44:03
\.


--
-- Data for Name: padrinos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.padrinos (id, nom_com_pad, num_pad, genero_pad, carnet_pad, created_at, updated_at) FROM stdin;
1	jhon mamani	\N	M	15896481	2025-05-12 07:17:43	2025-05-12 07:17:43
2	jhon mamani	\N	M	15896481	2025-05-12 07:18:41	2025-05-12 07:18:41
3	jhon mamani	1	M	15896481	2025-05-12 07:22:33	2025-05-12 07:22:33
4	luna perez	2	F	68453278	2025-05-12 07:22:33	2025-05-12 07:22:33
5	jhon mamani	1	M	15896481	2025-05-12 07:24:22	2025-05-12 07:24:22
6	luna perez	2	F	68453278	2025-05-12 07:24:22	2025-05-12 07:24:22
7	jhon mamani	1	M	15896481	2025-05-12 07:25:20	2025-05-12 07:25:20
8	luna perez	2	F	68453278	2025-05-12 07:25:20	2025-05-12 07:25:20
9	jhon mamani	1	M	15896481	2025-05-12 07:26:17	2025-05-12 07:26:17
10	luna perez	2	F	68453278	2025-05-12 07:26:17	2025-05-12 07:26:17
11	jhon mamani	1	M	56	2025-05-12 11:25:08	2025-05-12 11:25:08
12	hola	2	F	63	2025-05-12 11:25:08	2025-05-12 11:25:08
13	oh	1	M	1	2025-05-12 11:29:53	2025-05-12 11:29:53
14	\N	2	F	\N	2025-05-12 11:29:53	2025-05-12 11:29:53
15	p	1	M	1	2025-05-12 11:32:35	2025-05-12 11:32:35
16	Sarah Paco Quino	1	F	98584123	2025-05-14 03:46:07	2025-05-14 03:46:07
17	Diego Roly Pinto Colque	2	M	14527841	2025-05-14 03:46:07	2025-05-14 03:46:07
18	Sarah Paco Quino	1	F	98584123	2025-05-15 04:39:06	2025-05-15 04:39:06
19	Diego Roly Pinto Colque	2	M	14527841	2025-05-15 04:39:06	2025-05-15 04:39:06
20	Sarah Paco Quino	1	F	98584123	2025-05-15 04:46:01	2025-05-15 04:46:01
21	Diego Roly Pinto Colque	2	M	14527841	2025-05-15 04:46:01	2025-05-15 04:46:01
22	Sarah Paco Quino	1	F	98584123	2025-05-15 04:49:30	2025-05-15 04:49:30
23	Diego Roly Pinto Colque	2	M	14527841	2025-05-15 04:49:30	2025-05-15 04:49:30
24	Sarah Paco Quino	1	F	98584123	2025-05-15 05:22:56	2025-05-15 05:22:56
25	Diego Roly Pinto Colque1	2	M	14527841	2025-05-15 05:22:56	2025-05-15 20:11:55
34	Sarah Paco Quino1	1	M	985841231	2025-05-16 05:32:32	2025-05-16 05:32:32
35	Diego Roly Pinto Colque	2	F	145278412	2025-05-16 05:32:32	2025-05-16 05:32:32
38	Sarah Paco Quino	1	F	98584123	2025-05-16 05:41:35	2025-05-16 05:41:35
39	Diego Roly Pinto Colque	2	M	14527841	2025-05-16 05:41:35	2025-05-16 05:41:35
40	Sarah Paco Quino	1	F	98584123	2025-05-16 05:42:23	2025-05-16 05:42:23
41	Diego Roly Pinto Colque	2	M	14527841	2025-05-16 05:42:23	2025-05-16 05:42:23
44	Sarah Paco Quino1	1	M	985841231	2025-05-16 06:07:18	2025-05-16 06:07:18
45	Diego Roly Pinto Colque1	2	F	145278411	2025-05-16 06:07:18	2025-05-16 06:07:18
48	luis	1	M	98584123	2025-05-18 06:26:06	2025-05-18 06:26:06
49	sarah	2	F	14527841	2025-05-18 06:26:06	2025-05-18 06:26:06
50	Danner Nils Pantoja Esteban	1	M	36562145	2025-05-19 06:46:57	2025-05-19 06:46:57
51	cristin	2	F	14527841	2025-05-19 06:46:57	2025-05-19 06:46:57
52	Danner Ruiz	1	M	36521956	2025-05-19 07:35:29	2025-05-19 07:35:29
53	Carla Monseñado	2	F	785421569	2025-05-19 07:35:29	2025-05-19 07:35:29
54	jhon mamani	1	M	36521956	2025-05-19 08:04:16	2025-05-19 08:04:16
55	Carla Monseñado	2	F	63659844	2025-05-19 08:04:16	2025-05-19 08:04:16
57	Carla Monseñado	2	F	63659844	2025-05-19 08:06:17	2025-05-19 08:06:17
58	federico zapata rojas	1	M	74147854	2025-05-19 08:33:34	2025-05-19 08:33:34
59	Carla muñoz	2	F	25466985	2025-05-19 08:33:34	2025-05-19 08:33:34
60	Danner Nils Pantoja Esteban	1	M	36562145	2025-05-21 00:41:09	2025-05-21 00:41:09
61	Cristin Limachi	2	F	145741364	2025-05-21 00:41:09	2025-05-21 00:41:09
62	Axel Celaya	1	M	12578421	2025-05-22 08:57:21	2025-05-22 08:57:21
63	Miranda chambi Ozwel	2	F	17542634	2025-05-22 10:27:34	2025-05-22 10:27:34
64	Arnold Eduardo Alabe Balboa	1	M	42366524	2025-05-22 10:56:36	2025-05-22 10:56:36
56	jhon mamani medina	1	M	36521956	2025-05-19 08:06:17	2025-05-22 22:10:08
65	Sarah Paco Quino	1	F	985841231	2025-06-05 20:12:08	2025-06-05 20:12:08
66	sarah	2	M	14527841	2025-06-05 20:12:08	2025-06-05 20:12:08
67	Sarah Paco Quino	1	M	985841231	2025-06-05 20:55:32	2025-06-05 20:55:32
68	sarah	2	F	14527841	2025-06-05 20:55:32	2025-06-05 20:55:32
69	Jose Aranibar	1	M	6273239	2025-06-23 14:35:49	2025-06-23 14:35:49
70	Sharon Castellon	2	F	6953665	2025-06-23 14:35:49	2025-06-23 14:35:49
\.


--
-- Data for Name: parroquias; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.parroquias (id, nom_par, telefono_par, pais_par, municipio_par, ciudad_par, provincia_par, calle_par, estado_par, created_at, updated_at, coordenadas, id_capilla) FROM stdin;
1	Santuario Jesús del Gran Poder	75842363	Bolivia	Murillo	La Paz	Departamento de La Paz	GV24+3XV, La Paz, Bolivia	activo	2025-05-11 05:16:39	2025-05-18 09:24:57	-16.49979008328453,-68.14258771292825	1
2	Santisima Trinidad	7985462	Bolivia	Murillo	La Paz	Departamento de La Paz	Max Paredes	activo	2025-05-11 21:18:19	2025-05-18 09:25:11	-16.498555234750764,-68.14081610400453	1
4	santuario lorenzo	7412242	Bolivia	Murillo	La Paz	Departamento de La Paz	Calle Colon	activo	2025-06-08 15:24:08	2025-06-08 15:24:08	-16.495441564374573,-68.13170505192845	4
3	San Fran Cisco	75846992	Bolivia	Murillo	La Paz	Departamento de La Paz	Sagarnaga	inactivo	2025-05-18 09:39:49	2025-06-23 11:24:34	-16.4964159,-68.1371624	2
5	exaltacion	74581224	Bolivia	Murillo	La Paz	Departamento de La Paz	GV23+PVX, La Paz, Bolivia	activo	2025-06-23 14:24:06	2025-06-23 14:24:06	-16.4980831,-68.14523679999999	\N
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: personas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.personas (id, nom_per, ap_pat_per, ap_mat_per, fecha_nac_per, lugar_nac_per, genero_per, carnet_per, estado_civ_per, domicilio_per, regis_civ_per, part_civ_per, lib_civ_per, nom_pa_per, ap_pat_pad_per, ap_mat_pad_per, nom_mad_per, ap_pat_mad_per, ap_mat_mad_per, estado_per, created_at, updated_at) FROM stdin;
1	Mauricio Danera	Pantojaa	Vasquez	2001-05-10	la paz	Masculino	13736071	Divorciado(a)	altochiniji av.5 de agosto	12	12	wq	rafael alejandro	quisbert	guarachi	rafael alejandro	quisbert	guarachi	activo	2025-05-11 06:25:56	2025-06-08 11:27:43
4	Natalia Arwen Andrea	Perales	Iturri	2008-02-05	la paz	Femenino	14587412	Soltero(a)	av. 6 de agosto	2	32	12x	Sergio Omar	Perales	\N	Andrea	Iturri	\N	inactivo	2025-05-16 10:19:39	2025-06-12 21:28:15
10	Mario	Soto	Fernandez	1993-09-15	Sucre	Masculino	4852930 SC	Soltero(a)	La Paz, Bolivia	654987	321654	987321	Hector	Soto	Paredes	Nelly	Fernandez	Vega	activo	2025-05-18 02:24:44	2025-05-18 06:29:14
12	Daniel	Lopez	Garcia	1989-04-28	La Paz	Masculino	4627382 LP	Soltero(a)	La Paz, Bolivia	123789	456321	321456	Ernesto	Lopez	Quiroga	Rosa	Garcia	Marquez	activo	2025-05-18 02:24:44	2025-05-18 06:29:16
3	rafael alejandro	quisbert	guarachi	2004-09-26	la paz	Masculino	98674869	Soltero(a)	altochiniji av.5 de agosto	12	12	12	Juan	quisbert	mamani	Maria	Guarachi	Quispe	activo	2025-05-14 03:44:01	2025-05-14 03:44:01
5	Pedro Adrian	Beltran	Villegas	2004-04-06	la paz	Masculino	7458657	Soltero(a)	calle murillo	21	3m	1a	Carlos Cristian	Beltran	Villegas	\N	\N	\N	activo	2025-05-16 10:24:59	2025-05-16 10:24:59
14	Raul	Fernandez	Aguilar	1996-08-03	Potosí	Masculino	5019273 PT	Soltero(a)	La Paz, Bolivia	321987	654789	987654	Felipe	Fernandez	Torrico	Dina	Aguilar	Sanchez	activo	2025-05-18 02:24:44	2025-05-18 06:29:18
2	Amilcar	Mamani	Patzi	2024-04-12	La Paz	Masculino	96784581	Soltero(a)	Chijini	1-x	2_1	3-z	Diego	Mamani	\N	Luciana	Patzi	\N	activo	2025-05-12 10:34:13	2025-05-16 20:55:15
8	Jorge	Rios	Vargas	1988-11-24	Cochabamba	Masculino	4823941 CB	Soltero(a)	La Paz, Bolivia	852741	963258	741852	Oscar	Rios	Suarez	Carmen	Vargas	Lima	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
11	Paola	Ramirez	Campos	1991-02-10	Tarija	Femenino	5728391 TJ	Soltero(a)	La Paz, Bolivia	369852	147258	258369	Julio	Ramirez	Luna	Silvia	Campos	Delgado	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
13	Carla	Gutierrez	Mamani	1994-10-20	Oruro	Femenino	3958721 OR	Soltero(a)	La Paz, Bolivia	789456	963741	654321	Victor	Gutierrez	Soria	Patricia	Mamani	Choque	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
16	Eduardo	Vargas	Llanos	1987-12-30	Santa Cruz	Masculino	4839274 SC	Soltero(a)	La Paz, Bolivia	951753	357456	456789	Antonio	Vargas	Rivera	Marta	Llanos	Rojas	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
18	Nelson	Rojas	Quispe	1986-03-14	Pando	Masculino	5839127 PA	Soltero(a)	La Paz, Bolivia	963852	321987	654123	Pedro	Rojas	Mamani	Ines	Quispe	Chambi	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
20	Luis	Aguilar	Zapata	1985-05-22	Chuquisaca	Masculino	4938572 CH	Soltero(a)	La Paz, Bolivia	951852	159456	357258	German	Aguilar	Cardozo	Leticia	Zapata	Medina	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
23	Brenda	Vega	Guzman	1991-09-10	El Alto	Femenino	4892731 LP	Soltero(a)	La Paz, Bolivia	147951	852159	951357	Martin	Vega	Reyes	Sandra	Guzman	Salinas	Inactivo	2025-05-18 02:24:44	2025-05-18 02:24:44
30	Natalia	Martinez	Poma	1996-02-20	La Paz	Femenino	5029381 LP	Soltero(a)	La Paz, Bolivia	357159	123456	789321	Alfredo	Martinez	Soliz	Yolanda	Poma	Tapia	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
15	Sofia	Reyes	Cortez	1990-06-12	Beni	Femenino	4728392 BE	Soltero(a)	La Paz, Bolivia	741963	852147	963258	Manuel	Reyes	Flores	Teresa	Cortez	Montes	activo	2025-05-18 02:24:44	2025-05-18 06:29:20
17	Mariela	Zambrana	Salazar	1998-01-05	La Paz	Femenino	5923841 LP	Soltero(a)	La Paz, Bolivia	357159	951357	159753	Ivan	Zambrana	Garzon	Gloria	Salazar	Perez	activo	2025-05-18 02:24:44	2025-05-18 06:29:21
19	Fernanda	Torrez	Velasco	1993-07-09	La Paz	Femenino	4728359 LP	Soltero(a)	La Paz, Bolivia	321456	654321	789321	Jorge	Torrez	Gutierrez	Sonia	Velasco	Poma	activo	2025-05-18 02:24:44	2025-05-18 06:29:23
21	Adriana	Cruz	Loayza	1997-11-17	La Paz	Femenino	4923847 LP	Soltero(a)	La Paz, Bolivia	456852	789654	147258	Cesar	Cruz	Soliz	Isabel	Loayza	Mamani	activo	2025-05-18 02:24:44	2025-05-18 06:29:25
22	Rodrigo	Salinas	Mendez	1992-08-21	Cochabamba	Masculino	5738291 CB	Soltero(a)	La Paz, Bolivia	789951	951456	654987	Pablo	Salinas	Cespedes	Lucia	Mendez	Ramos	activo	2025-05-18 02:24:44	2025-05-18 06:29:26
24	Andres	Paredes	Flores	1990-04-13	La Paz	Masculino	4738294 LP	Soltero(a)	La Paz, Bolivia	753159	159852	357951	Ramon	Paredes	Villegas	Elena	Flores	Jimenez	activo	2025-05-18 02:24:44	2025-05-18 06:29:27
25	Monica	Morales	Serrano	1989-02-25	Tarija	Femenino	5823491 TJ	Soltero(a)	La Paz, Bolivia	456789	321654	852147	Diego	Morales	Quiñones	Beatriz	Serrano	Zeballos	activo	2025-05-18 02:24:44	2025-05-18 06:29:28
27	Sebastian	Cardenas	Flores	1987-01-25	Oruro	Masculino	5293842 OR	Soltero(a)	La Paz, Bolivia	951753	753159	258369	Carlos	Cardenas	Guzman	Paula	Flores	Arze	inactivo	2025-05-18 02:27:08	2025-05-18 06:29:36
28	Diana	Navarro	Velasco	1995-04-03	Potosí	Femenino	5839201 PT	Soltero(a)	La Paz, Bolivia	147258	951753	963258	Enrique	Navarro	Condori	Adela	Velasco	Quispe	activo	2025-05-18 02:27:08	2025-05-18 06:29:32
29	Felipe	Rojas	Rivera	1990-12-11	Tarija	Masculino	4920381 TJ	Soltero(a)	La Paz, Bolivia	852147	159753	741852	Orlando	Rojas	Camacho	Lucia	Rivera	Llanos	activo	2025-05-18 02:27:08	2025-05-18 06:29:38
26	Gabriela	Arce	Mamani	1994-06-15	La Paz	Femenino	6012398 LP	Soltero(a)	La Paz, Bolivia	321456	456123	789456	Rodolfo	Arce	Ticona	Leticia	Mamani	Lopez	activo	2025-05-18 02:27:08	2025-05-18 06:29:34
6	Carlos	Gonzales	Lopez	1990-05-12	La Paz	Masculino	5678492 LP	Soltero(a)	La Paz, Bolivia	123456	789012	345678	Luis	Gonzales	Soto	Maria	Lopez	Fernandez	inactivo	2025-05-18 02:24:44	2025-05-24 15:59:36
7	Ana	Perez	Gomez	1995-03-18	El Alto	Femenino	4589231 LP	Soltero(a)	La Paz, Bolivia	456123	789321	123789	Miguel	Perez	Quispe	Luisa	Gomez	Mamani	inactivo	2025-05-18 02:24:44	2025-05-24 16:00:46
9	Lucia	Mendoza	Quiroga	1992-07-02	La Paz	Femenino	3948124 LP	Soltero(a)	La Paz, Bolivia	753951	159357	357159	Alberto	Mendoza	Arce	Dora	Quiroga	Cortez	inactivo	2025-05-18 02:24:44	2025-05-24 16:00:48
33	Oscar	Chavez	Lima	1991-11-15	Beni	Masculino	4920385 BE	Soltero(a)	La Paz, Bolivia	963741	321789	159357	Javier	Chavez	Salinas	Roxana	Lima	Paredes	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
36	Lorena	Perez	Aramayo	1997-09-04	La Paz	Femenino	5839203 LP	Soltero(a)	La Paz, Bolivia	147963	789654	123987	Andres	Perez	Zapata	Silvia	Aramayo	Fernandez	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
39	Mauricio	Villca	Paredes	1990-10-18	Sucre	Masculino	5739204 SC	Soltero(a)	La Paz, Bolivia	654789	852147	951357	Ismael	Villca	Jimenez	Adriana	Paredes	Delgado	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
42	Pamela	Torrico	Soliz	1987-02-26	Beni	Femenino	5923846 BE	Soltero(a)	La Paz, Bolivia	321456	123789	963258	Victor	Torrico	Medina	Rosmery	Soliz	Montenegro	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
48	Tatiana	Calle	Quintana	1994-11-19	La Paz	Femenino	5093845 LP	Soltero(a)	La Paz, Bolivia	258369	654123	123789	Elias	Calle	Rojas	Gabriela	Quintana	Guzman	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
51	Martin	Siles	Medina	1990-03-15	Pando	Masculino	5930285 PA	Soltero(a)	La Paz, Bolivia	741852	951357	258147	Francisco	Siles	Ramos	Nora	Medina	Perez	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
54	Karen	Delgado	Paredes	1993-12-03	La Paz	Femenino	5739207 LP	Soltero(a)	La Paz, Bolivia	456987	321654	963258	Hector	Delgado	Quispe	Daniela	Paredes	Mamani	Inactivo	2025-05-18 02:27:08	2025-05-18 02:27:08
52	Estefania	Tapia	Gomez	1996-07-26	La Paz	Femenino	5729306 LP	Soltero(a)	La Paz, Bolivia	852147	147258	963741	Ruben	Tapia	Zambrana	Gloria	Gomez	Arce	inactivo	2025-05-18 02:27:08	2025-05-18 06:29:04
31	Hugo	Salazar	Cruz	1989-07-29	Santa Cruz	Masculino	5738920 SC	Soltero(a)	La Paz, Bolivia	321456	654987	987321	Marco	Salazar	Perez	Marina	Cruz	Choque	activo	2025-05-18 02:27:08	2025-05-18 06:29:39
50	Nicole	Campos	Delgado	1995-01-27	La Paz	Femenino	5019284 LP	Soltero(a)	La Paz, Bolivia	654987	357951	789321	Alvaro	Campos	Torrico	Eva	Delgado	Fernandez	activo	2025-05-18 02:27:08	2025-05-18 06:28:49
44	Camila	Cordero	Tapia	1995-09-01	Potosí	Femenino	5093842 PT	Soltero(a)	La Paz, Bolivia	654321	789456	951357	Sergio	Cordero	Chambi	Lidia	Tapia	Pinto	activo	2025-05-18 02:27:08	2025-05-18 06:28:51
45	Marcos	Chambi	Mamani	1990-12-14	La Paz	Masculino	5728398 LP	Soltero(a)	La Paz, Bolivia	357951	951456	357159	Oscar	Chambi	Rojas	Julia	Mamani	Aliaga	activo	2025-05-18 02:27:08	2025-05-18 06:28:52
46	Claudia	Pinto	Aliaga	1989-08-31	El Alto	Femenino	4920387 LP	Soltero(a)	La Paz, Bolivia	123456	654789	951852	Armando	Pinto	Vargas	Dina	Aliaga	Mamani	activo	2025-05-18 02:27:08	2025-05-18 06:28:52
47	Alvaro	Zeballos	Villegas	1986-05-23	Cochabamba	Masculino	5739206 CB	Soltero(a)	La Paz, Bolivia	357159	159753	456789	Carlos	Zeballos	Salinas	Veronica	Villegas	Rivera	activo	2025-05-18 02:27:08	2025-05-18 06:28:54
49	Ruben	Aliaga	Montes	1992-04-08	Oruro	Masculino	5829305 OR	Soltero(a)	La Paz, Bolivia	321789	789654	753159	Jaime	Aliaga	Campos	Blanca	Montes	Tapia	activo	2025-05-18 02:27:08	2025-05-18 06:29:01
32	Valeria	Lopez	Condori	1993-10-06	La Paz	Femenino	5839204 LP	Soltero(a)	La Paz, Bolivia	456852	753159	654123	Raul	Lopez	Fernandez	Rosa	Condori	Chambi	activo	2025-05-18 02:27:08	2025-05-18 06:29:40
53	Cristian	Montenegro	Suarez	1988-09-29	Chuquisaca	Masculino	5028391 CH	Soltero(a)	La Paz, Bolivia	753951	159753	852369	Ricardo	Montenegro	Soria	Miriam	Suarez	Lopez	activo	2025-05-18 02:27:08	2025-05-18 06:29:03
34	Veronica	Guzman	Arze	1992-08-22	El Alto	Femenino	5093821 LP	Soltero(a)	La Paz, Bolivia	951852	159456	456789	Mario	Guzman	Vega	Elsa	Arze	Zeballos	activo	2025-05-18 02:27:08	2025-05-18 06:29:42
35	Ivan	Quispe	Ticona	1986-06-17	Pando	Masculino	5728390 PA	Soltero(a)	La Paz, Bolivia	123789	321654	852369	Dario	Quispe	Lopez	Reina	Ticona	Soria	activo	2025-05-18 02:27:08	2025-05-18 06:29:43
37	Ricardo	Flores	Vargas	1985-05-14	Cochabamba	Masculino	4820391 CB	Soltero(a)	La Paz, Bolivia	357456	951753	258147	Julian	Flores	Montes	Natalia	Vargas	Cortez	activo	2025-05-18 02:27:08	2025-05-18 06:29:45
38	Jessica	Medina	Camacho	1994-03-10	Oruro	Femenino	5029385 OR	Soltero(a)	La Paz, Bolivia	456123	789321	321654	Samuel	Medina	Cardozo	Celia	Camacho	Gonzales	activo	2025-05-18 02:27:08	2025-05-18 06:29:46
40	Marina	Soria	Galvez	1988-01-30	Tarija	Femenino	5728395 TJ	Soltero(a)	La Paz, Bolivia	951753	753159	456987	Arturo	Soria	Rivera	Margarita	Galvez	Gutierrez	activo	2025-05-18 02:27:08	2025-05-18 06:29:50
41	Fernando	Rivera	Ramos	1991-07-21	La Paz	Masculino	4829305 LP	Soltero(a)	La Paz, Bolivia	852963	741963	147258	Jorge	Rivera	Zambrana	Irene	Ramos	Quispe	activo	2025-05-18 02:27:08	2025-05-18 06:29:51
43	Julio	Garzon	Cespedes	1993-06-07	La Paz	Masculino	5839209 LP	Soltero(a)	La Paz, Bolivia	753951	456321	321789	Eduardo	Garzon	Vargas	Antonia	Cespedes	Luna	activo	2025-05-18 02:27:08	2025-05-18 06:29:52
55	Farid Lucas	Colque	Patzi	2021-05-15	La Paz	Masculino	96784581	Soltero(a)	prado	6	2_1	7	carim	Colque	vensema	Maria	Pozo	Idarte	activo	2025-05-19 08:04:15	2025-05-19 08:04:15
56	Farid Lucas	Colque	Patzi	2021-05-15	La Paz	Masculino	96784581	Soltero(a)	prado	6	2_1	7	carim	Colque	vensema	Maria	Pozo	Idarte	activo	2025-05-19 08:06:17	2025-05-19 08:06:17
57	jorge ricardoo	luna	aranivar	2021-05-01	La Paz	Masculino	96784581	Soltero(a)	el alto	6	52	3-z	romulo	luna	perez	ana	aranivar	celaya	activo	2025-05-19 08:33:34	2025-05-19 08:43:51
58	jhonatan	quispe	\N	2024-04-08	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-20 07:44:04	2025-05-20 07:44:04
59	micaela	puñe	\N	2025-05-01	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-20 09:30:28	2025-05-20 09:30:28
60	Bernardo Cecilio	Morales	\N	2025-04-15	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-20 10:10:03	2025-05-20 10:10:03
61	Mauricio Sebastian	Vasquez	Guillen	2005-08-03	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-21 00:35:25	2025-05-21 00:35:25
62	Esteban Camilo	Butron	Armendia	2025-05-01	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-22 05:17:46	2025-05-22 05:17:46
63	Brayan Ricardo	Peñaloza	Zapata	2000-02-10	La Paz	Masculino	25452146	Soltero(a)	viacha	41	24	67	Cesar	Peñaloza	Averanga	Zamanta	Zapata	Laura	activo	2025-05-22 08:57:21	2025-05-22 10:27:34
64	Fabiola Andrea	Mauricio	\N	2004-04-19	La Paz	Femenino	25452146	Soltero(a)	buenos aires	89	23	61	\N	\N	\N	Maria Eugenia	Mauricio	Aguilar	activo	2025-05-22 10:56:36	2025-05-22 10:56:36
65	Samuel	Mamani	\N	2024-07-21	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-22 14:10:57	2025-05-22 14:10:57
66	pedro	choque	\N	2025-05-01	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-22 22:18:02	2025-05-22 22:18:02
67	maria jose nicole	ortega	Villca	2005-08-01	la paz	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-05-23 16:22:26	2025-05-23 16:22:26
68	Juancho Ronald	Castro	Alvarez	2025-05-29	la paz	Masculino	13736071	Soltero(a)	altochiniji av.5 de agosto	12	12	wq	Mauricio Daner	Pantoja	Vasques	Mauricio Daner	Pantoja	Vasques	activo	2025-06-05 20:12:08	2025-06-05 20:12:08
69	Juancho Ronald	Castro	Alvarez	2025-02-05	la paz	Masculino	13736071	Soltero(a)	altochiniji av.5 de agosto	12	12	wq	Mauricio Daner	Pantoja	Vasques	Mauricio Daner	Pantoja	Vasques	activo	2025-06-05 20:55:32	2025-06-05 20:55:32
70	lorenzo	pardo	machaca	2025-05-01	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-06-08 15:27:32	2025-06-08 15:27:32
71	Farid Lucas	luna	\N	2021-01-06	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-06-12 21:32:33	2025-06-12 21:32:33
72	Luis Adolfo	Alvarez	Guerra2	2025-06-22	la paz	Masculino	3401527	Casado(a)	mi casa	54	78	1	Romulo	Alvarez	Benoni	Yolanda	Guerra	Salinas	activo	2025-06-23 14:35:49	2025-06-23 14:35:49
73	maria eugenia	pinto	paco	2025-06-04	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-06-23 14:42:11	2025-06-23 14:42:11
74	rafael alejandro	quisbert	guarachi	2025-06-01	\N	Masculino	\N	Soltero(a)	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	activo	2025-06-24 16:39:24	2025-06-24 16:39:24
\.


--
-- Data for Name: rols; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.rols (id, nom_rol, created_at, updated_at) FROM stdin;
1	Super Administrador	2025-05-10 06:13:39	2025-05-10 06:13:39
2	Arzobispado	2025-05-14 21:21:03	2025-05-14 21:21:03
3	Obispo	2025-05-14 21:21:03	2025-05-14 21:21:03
4	Vicario	2025-05-14 21:21:03	2025-05-14 21:21:03
5	Parroco	2025-05-14 21:21:03	2025-05-14 21:21:03
6	Rector	2025-05-14 21:21:03	2025-05-14 21:21:03
7	Sacerdote	2025-05-14 21:21:03	2025-05-14 21:21:03
8	Secretario	2025-05-14 21:21:03	2025-05-14 21:21:03
9	Fiel	2025-05-14 21:21:03	2025-05-14 21:21:03
\.


--
-- Data for Name: sacramentos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sacramentos (id, tipo_sac, fecha_sac, id_per_1, id_par_2, created_at, updated_at) FROM stdin;
2	bautizo	2025-05-11	1	1	2025-05-12 07:12:06	2025-05-12 07:12:06
3	bautizo	2025-05-11	1	1	2025-05-12 07:16:52	2025-05-12 07:16:52
4	bautizo	2025-05-11	1	1	2025-05-12 07:17:43	2025-05-12 07:17:43
5	bautizo	2025-05-11	1	1	2025-05-12 07:18:40	2025-05-12 07:18:40
6	bautizo	2025-05-11	1	1	2025-05-12 07:22:33	2025-05-12 07:22:33
7	bautizo	2025-05-11	1	1	2025-05-12 07:24:22	2025-05-12 07:24:22
8	bautizo	2025-05-11	1	1	2025-05-12 07:25:20	2025-05-12 07:25:20
9	bautizo	2025-05-10	1	2	2025-05-12 07:26:17	2025-05-12 07:26:17
1	bautizo	2025-05-01	2	2	2025-05-12 07:08:04	2025-05-12 10:41:36
10	bautizo	2001-05-09	2	1	2025-05-12 11:29:53	2025-05-12 11:29:53
11	bautizo	2008-05-06	1	2	2025-05-12 11:32:35	2025-05-12 11:32:35
12	bautizo	2025-05-01	3	1	2025-05-14 03:46:07	2025-05-14 03:46:07
13	bautizo	2004-02-01	3	1	2025-05-15 04:39:06	2025-05-15 04:39:06
14	bautizo	2006-08-18	2	2	2025-05-15 04:46:01	2025-05-15 04:46:01
15	bautizo	2019-12-01	1	1	2025-05-15 04:49:30	2025-05-15 04:49:30
16	bautizo	2001-06-09	2	2	2025-05-15 05:22:56	2025-05-15 05:22:56
17	matrimonio	2000-08-09	\N	2	2025-05-16 04:46:06	2025-05-16 04:46:06
18	matrimonio	2010-10-10	\N	1	2025-05-16 05:05:44	2025-05-16 05:25:14
19	matrimonio	2001-02-10	\N	2	2025-05-16 05:33:27	2025-05-16 05:33:27
20	matrimonio	2001-04-21	\N	2	2025-05-16 05:42:23	2025-05-16 05:42:23
21	matrimonio	2001-06-06	\N	1	2025-05-16 05:48:57	2025-05-16 05:48:57
22	matrimonio	2011-11-11	\N	1	2025-05-16 06:02:29	2025-05-16 06:07:18
23	matrimonio	2025-12-16	\N	1	2025-05-16 10:27:36	2025-05-16 10:27:36
24	bautizo	2025-03-28	4	1	2025-05-18 06:26:06	2025-05-18 06:26:06
25	bautizo	2024-05-06	11	3	2025-05-19 06:46:56	2025-05-19 06:46:56
26	bautizo	2023-06-30	24	1	2025-05-19 07:35:29	2025-05-19 07:35:29
29	bautizo	2025-05-16	57	1	2025-05-19 08:33:34	2025-05-19 08:33:34
27	bautizo	2024-02-10	54	1	2025-05-19 08:04:16	2025-05-19 08:04:16
28	bautizo	2024-02-10	55	1	2025-05-19 08:06:17	2025-05-19 08:06:17
30	bautizo	2025-05-31	58	2	2025-05-20 07:44:04	2025-05-20 07:44:04
31	bautizo	2025-06-27	59	2	2025-05-20 09:30:28	2025-05-20 09:42:34
32	bautizo	2025-05-31	60	1	2025-05-20 10:10:03	2025-05-20 10:10:03
33	bautizo	2025-11-20	61	1	2025-05-21 00:35:25	2025-05-21 00:35:25
34	bautizo	2025-07-11	62	1	2025-05-22 05:17:46	2025-05-22 05:17:46
36	confirmacion	2024-05-24	64	1	2025-05-22 10:56:36	2025-05-22 11:03:08
37	bautizo	2025-06-14	65	1	2025-05-22 14:10:57	2025-05-22 14:10:57
35	comunion	2014-01-25	63	1	2025-05-22 08:57:21	2025-05-22 14:31:50
38	bautizo	2025-05-31	66	1	2025-05-22 22:18:02	2025-05-22 22:18:02
39	bautizo	2025-07-31	67	1	2025-05-23 16:22:26	2025-05-23 16:22:26
40	comunion	2025-06-05	68	1	2025-06-05 20:12:08	2025-06-05 20:12:08
41	bautizo	2025-06-07	69	2	2025-06-05 20:55:32	2025-06-05 20:55:32
42	bautizo	2025-11-29	70	1	2025-06-08 15:27:32	2025-06-08 15:27:32
43	bautizo	2025-06-29	71	1	2025-06-12 21:32:33	2025-06-12 21:32:33
44	bautizo	2025-06-23	72	1	2025-06-23 14:35:49	2025-06-23 14:35:49
45	bautizo	2025-06-29	73	2	2025-06-23 14:42:11	2025-06-23 14:42:11
46	bautizo	2025-06-29	74	1	2025-06-24 16:39:24	2025-06-24 16:39:24
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
j1Sz5taVo1JpYm30fJ5vUteZp4vOBsD5rmn8uJ6W	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0	YTo1OntzOjY6Il90b2tlbiI7czo0MDoieXBYTHhoaVFTNXpYTE92VGJEOU1LUkFmUW9zTDVoSHBoUWZZcVNJUiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQ0OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYmF1dGl6b3MvMi9jZXJ0aWZpY2FkbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==	1759194425
8sUM3I6M4stJKnmV922XSmqfjS613JJl8gs6uFKL	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0	YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUnVWckQzNWlmZ1hUeEc4MHhuNGtCYkZueUhGaUsxRGVOdkp2dEd5RyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZXZlbnRvcy1yZXBvcnRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9	1759828451
EDeSkPEpXZJblycDzmokf9Km3xKrqV6fPpuf7nyr	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0	YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYlpTWEw4RERiMHAwTkZFZGlYMmZRZTFIY3JqclpNM2w0bGVTRVBBbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZXZlbnRvcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==	1759829457
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.usuarios (id, correo_usu, contra_usu, estado_usu, id_rol_1, id_mie_1, created_at, updated_at, remember_token) FROM stdin;
9	mauriciovas@gmail.com	$2y$12$skCZ7QWl0Wi/m8xJKvCGN.QXW3IvyulfayilizhAJ4SghzpMalrhG	inactivo	9	9	2025-05-21 00:36:42	2025-06-08 15:24:43	\N
1	jhairpinto8@gmail.com	$2y$12$xV7tYveCnGASgFlHj3bgM..USLqOXUPFXAgMCZJiZlTMQ2.M8LsBO	activo	1	1	2025-05-10 10:14:10	2025-05-11 06:41:10	0v4Ql3JuNA0nyEHlpKGZoapxwuecu2N6FIv1MAH5kJh8ZiC4aPWBUgvgbGGt
18	alvarezcastrogaston@gmail.com	$2y$12$Vq6C24l6R6zDn7MMQjBYvufCxp4zwYrAuwsspvd53by2MA510GQdi	activo	9	18	2025-07-14 20:22:36	2025-07-14 20:22:36	\N
2	mauricio@gmail.com	$2y$12$U2pClFzw8.xe4/ApgpTr1uXjzGjsg/4BUQ8SZmnnxC8gyCoOvL/2q	inactivo	1	2	2025-05-12 10:35:33	2025-05-14 20:12:22	\N
3	duglas@gmail.com	$2y$12$XxEGh.X6xSWlP2Cam.3LtuUFf/GgfSknUtSKOSTXJhGhpVfTRC1fi	activo	5	3	2025-05-15 01:34:09	2025-05-18 08:52:54	\N
11	cristopher@gmail.com	$2y$12$ZiR6gG8gBTV0i2b.2yoimeIsMYCQqHF97WFSriHrlEwm7hMGegKwG	activo	7	11	2025-05-22 10:25:32	2025-05-22 10:25:32	\N
12	soloes53@gmail.com	$2y$12$XSdcj73K0/2a.kgBp4he5.PH8AGnJkEc/oCzUq0eY3b9GmoDvv6Wy	activo	9	12	2025-05-22 14:00:27	2025-05-22 14:00:27	\N
6	rafa@gmail.com	$2y$12$W5xwaiAJoebpa.APkx3nsuFCFOPgLGd3fRCvn.voMjnfCenhvAPx.	activo	8	6	2025-05-18 05:30:33	2025-05-18 11:35:53	\N
13	saul@gmail.com	$2y$12$8G2Vlsi7pMd98Ubnm1wR8uhNx5q1wdjP9q7na.4IZ56bmb5zT3mI.	activo	2	13	2025-05-22 14:05:39	2025-05-22 14:16:06	\N
8	jhosep@gmail.com	$2y$12$AZu3g4TllvONZjS4c2asfuEJsdvtHl1ZDyKy2LxcZdzVuH.S60TXO	activo	6	8	2025-05-18 11:26:58	2025-05-20 06:02:55	\N
14	estela@gmail.com	$2y$12$o0oW7nstNFEQ9bU1jqjFt.rDxvSEoRM6YAn94UZsznQePDOEQX1sO	activo	9	14	2025-05-22 20:37:35	2025-05-22 20:37:35	\N
7	carlos@gmail.com	$2y$12$/mppMcuNNuOJzMJcdbperuPif6n8zZEU2FyNbTKkyXCv7ycoFo53S	activo	7	7	2025-05-18 11:10:16	2025-05-20 06:03:05	\N
15	nicolortega131@gmail.com	$2y$12$wTcBQoJNAJngskLcNGGkh.xMqhBEBug1LDXtdxTzDzWz7bGzLRGRy	activo	9	15	2025-05-23 16:18:49	2025-05-23 16:18:49	\N
10	oscar@gmail.com	$2y$12$07BI0yuMeJqa50tIh3t2zOHUmQeBAdHDe5dbtOqYQdPMBU8.K7SqC	inactivo	9	10	2025-05-22 00:47:31	2025-05-24 15:45:08	\N
5	mauro@gmail.com	$2y$12$J9ZBOkFcYSx0aKJFjKkTG.9wtFXHrZg7BogEc/aWb50.eMHB0riTu	activo	9	5	2025-05-18 05:27:51	2025-05-26 10:25:33	\N
16	sara@gmail.com	$2y$12$hbFbWuVcQAHcDcsWJRKQzeopNqelLzJqkZrtsQq5zfAo32PwX3ena	activo	9	16	2025-05-26 11:07:03	2025-05-26 11:07:03	\N
4	maria@gmail.com	$2y$12$EaR9jVjaERcQXQcQDi8xsu6WLLJ1JaTDp3dfZG33MpClTJbBj3Yxe	inactivo	5	4	2025-05-17 16:49:33	2025-06-08 11:26:06	\N
17	alex@gmail.com	$2y$12$NMuC2GUqOC3SeN3ML2Rrdew2b6OR..eqNzBdHygyyBnoob5AQKLfm	activo	9	17	2025-06-08 15:17:06	2025-06-08 15:17:06	\N
\.


--
-- Name: capillas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.capillas_id_seq', 4, true);


--
-- Name: certificados_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.certificados_id_seq', 1, false);


--
-- Name: comprobantes_evento_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.comprobantes_evento_id_seq', 19, true);


--
-- Name: comprobantes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.comprobantes_id_seq', 1, false);


--
-- Name: det_mats_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.det_mats_id_seq', 5, true);


--
-- Name: det_pads_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.det_pads_id_seq', 68, true);


--
-- Name: det_pars_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.det_pars_id_seq', 20, true);


--
-- Name: det_usus_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.det_usus_id_seq', 98, true);


--
-- Name: documentos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.documentos_id_seq', 103, true);


--
-- Name: eventos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.eventos_id_seq', 33, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: libros_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.libros_id_seq', 43, true);


--
-- Name: miembros_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.miembros_id_seq', 18, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 32, true);


--
-- Name: notas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.notas_id_seq', 20, true);


--
-- Name: padrinos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.padrinos_id_seq', 70, true);


--
-- Name: parroquias_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.parroquias_id_seq', 5, true);


--
-- Name: personas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personas_id_seq', 74, true);


--
-- Name: rols_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.rols_id_seq', 9, true);


--
-- Name: sacramentos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.sacramentos_id_seq', 46, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 1, false);


--
-- Name: usuarios_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.usuarios_id_seq', 18, true);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: capillas capillas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.capillas
    ADD CONSTRAINT capillas_pkey PRIMARY KEY (id);


--
-- Name: certificados certificados_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.certificados
    ADD CONSTRAINT certificados_pkey PRIMARY KEY (id);


--
-- Name: comprobantes_evento comprobantes_evento_codigo_comprobante_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes_evento
    ADD CONSTRAINT comprobantes_evento_codigo_comprobante_unique UNIQUE (codigo_comprobante);


--
-- Name: comprobantes_evento comprobantes_evento_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes_evento
    ADD CONSTRAINT comprobantes_evento_pkey PRIMARY KEY (id);


--
-- Name: comprobantes comprobantes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes
    ADD CONSTRAINT comprobantes_pkey PRIMARY KEY (id);


--
-- Name: det_mats det_mats_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_mats
    ADD CONSTRAINT det_mats_pkey PRIMARY KEY (id);


--
-- Name: det_pads det_pads_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pads
    ADD CONSTRAINT det_pads_pkey PRIMARY KEY (id);


--
-- Name: det_pars det_pars_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pars
    ADD CONSTRAINT det_pars_pkey PRIMARY KEY (id);


--
-- Name: det_usus det_usus_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_usus
    ADD CONSTRAINT det_usus_pkey PRIMARY KEY (id);


--
-- Name: documentos documentos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos
    ADD CONSTRAINT documentos_pkey PRIMARY KEY (id);


--
-- Name: eventos eventos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.eventos
    ADD CONSTRAINT eventos_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: libros libros_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.libros
    ADD CONSTRAINT libros_pkey PRIMARY KEY (id);


--
-- Name: miembros miembros_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.miembros
    ADD CONSTRAINT miembros_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notas notas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notas
    ADD CONSTRAINT notas_pkey PRIMARY KEY (id);


--
-- Name: padrinos padrinos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padrinos
    ADD CONSTRAINT padrinos_pkey PRIMARY KEY (id);


--
-- Name: parroquias parroquias_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.parroquias
    ADD CONSTRAINT parroquias_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: personas personas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personas
    ADD CONSTRAINT personas_pkey PRIMARY KEY (id);


--
-- Name: rols rols_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.rols
    ADD CONSTRAINT rols_pkey PRIMARY KEY (id);


--
-- Name: sacramentos sacramentos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sacramentos
    ADD CONSTRAINT sacramentos_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: usuarios usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (id);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: certificados certificados_id_usu_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.certificados
    ADD CONSTRAINT certificados_id_usu_1_foreign FOREIGN KEY (id_usu_1) REFERENCES public.usuarios(id) ON DELETE CASCADE;


--
-- Name: comprobantes_evento comprobantes_evento_generado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes_evento
    ADD CONSTRAINT comprobantes_evento_generado_por_foreign FOREIGN KEY (generado_por) REFERENCES public.usuarios(id) ON DELETE SET NULL;


--
-- Name: comprobantes_evento comprobantes_evento_id_evento_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes_evento
    ADD CONSTRAINT comprobantes_evento_id_evento_foreign FOREIGN KEY (id_evento) REFERENCES public.eventos(id) ON DELETE CASCADE;


--
-- Name: comprobantes comprobantes_id_usu_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comprobantes
    ADD CONSTRAINT comprobantes_id_usu_3_foreign FOREIGN KEY (id_usu_3) REFERENCES public.usuarios(id) ON DELETE CASCADE;


--
-- Name: det_mats det_mats_id_per_2_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_mats
    ADD CONSTRAINT det_mats_id_per_2_foreign FOREIGN KEY (id_per_2) REFERENCES public.personas(id) ON DELETE CASCADE;


--
-- Name: det_mats det_mats_id_per_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_mats
    ADD CONSTRAINT det_mats_id_per_3_foreign FOREIGN KEY (id_per_3) REFERENCES public.personas(id) ON DELETE CASCADE;


--
-- Name: det_mats det_mats_id_sac_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_mats
    ADD CONSTRAINT det_mats_id_sac_1_foreign FOREIGN KEY (id_sac_1) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: det_pads det_pads_id_pad_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pads
    ADD CONSTRAINT det_pads_id_pad_1_foreign FOREIGN KEY (id_pad_1) REFERENCES public.padrinos(id) ON DELETE CASCADE;


--
-- Name: det_pads det_pads_id_sac_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pads
    ADD CONSTRAINT det_pads_id_sac_3_foreign FOREIGN KEY (id_sac_3) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: det_pars det_pars_id_mie_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pars
    ADD CONSTRAINT det_pars_id_mie_3_foreign FOREIGN KEY (id_mie_3) REFERENCES public.miembros(id) ON DELETE CASCADE;


--
-- Name: det_pars det_pars_id_par_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_pars
    ADD CONSTRAINT det_pars_id_par_1_foreign FOREIGN KEY (id_par_1) REFERENCES public.parroquias(id) ON DELETE CASCADE;


--
-- Name: det_usus det_usus_id_mie_2_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_usus
    ADD CONSTRAINT det_usus_id_mie_2_foreign FOREIGN KEY (id_mie_2) REFERENCES public.miembros(id) ON DELETE CASCADE;


--
-- Name: det_usus det_usus_id_sac_2_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.det_usus
    ADD CONSTRAINT det_usus_id_sac_2_foreign FOREIGN KEY (id_sac_2) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: documentos documentos_id_sacramento_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos
    ADD CONSTRAINT documentos_id_sacramento_foreign FOREIGN KEY (id_sacramento) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: documentos documentos_id_usu_4_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos
    ADD CONSTRAINT documentos_id_usu_4_foreign FOREIGN KEY (id_usu_4) REFERENCES public.usuarios(id) ON DELETE SET NULL;


--
-- Name: documentos documentos_id_usu_5_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos
    ADD CONSTRAINT documentos_id_usu_5_foreign FOREIGN KEY (id_usu_5) REFERENCES public.usuarios(id) ON DELETE SET NULL;


--
-- Name: documentos documentos_id_usu_6_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.documentos
    ADD CONSTRAINT documentos_id_usu_6_foreign FOREIGN KEY (id_usu_6) REFERENCES public.usuarios(id) ON DELETE SET NULL;


--
-- Name: eventos eventos_id_par_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.eventos
    ADD CONSTRAINT eventos_id_par_3_foreign FOREIGN KEY (id_par_3) REFERENCES public.parroquias(id) ON DELETE SET NULL;


--
-- Name: eventos eventos_id_usu_3_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.eventos
    ADD CONSTRAINT eventos_id_usu_3_foreign FOREIGN KEY (id_usu_3) REFERENCES public.usuarios(id) ON DELETE CASCADE;


--
-- Name: libros libros_id_sac_4_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.libros
    ADD CONSTRAINT libros_id_sac_4_foreign FOREIGN KEY (id_sac_4) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: notas notas_id_sac_5_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notas
    ADD CONSTRAINT notas_id_sac_5_foreign FOREIGN KEY (id_sac_5) REFERENCES public.sacramentos(id) ON DELETE CASCADE;


--
-- Name: parroquias parroquias_id_capilla_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.parroquias
    ADD CONSTRAINT parroquias_id_capilla_foreign FOREIGN KEY (id_capilla) REFERENCES public.capillas(id) ON DELETE SET NULL;


--
-- Name: sacramentos sacramentos_id_par_2_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sacramentos
    ADD CONSTRAINT sacramentos_id_par_2_foreign FOREIGN KEY (id_par_2) REFERENCES public.parroquias(id) ON DELETE CASCADE;


--
-- Name: sacramentos sacramentos_id_per_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sacramentos
    ADD CONSTRAINT sacramentos_id_per_1_foreign FOREIGN KEY (id_per_1) REFERENCES public.personas(id) ON DELETE CASCADE;


--
-- Name: usuarios usuarios_id_mie_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_id_mie_1_foreign FOREIGN KEY (id_mie_1) REFERENCES public.miembros(id) ON DELETE CASCADE;


--
-- Name: usuarios usuarios_id_rol_1_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_id_rol_1_foreign FOREIGN KEY (id_rol_1) REFERENCES public.rols(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

