# CHANGELOG

## Unreleased

- **Breaking:** the names the SDK uses on the wire were renamed:
  - the `mytracelight-trace` header and the `mytracelight-*` baggage members carry the trace
  - `X-MyTraceLight-Auth`, `X-MyTraceLight-Rate-Limits` and the `application/x-mytracelight-envelope` content type
  - attributes set by the SDK start with `mytracelight.`, for example `mytracelight.op`, `mytracelight.origin` and `mytracelight.release`
  - the meta tag for the browser SDK is `<meta name="mytracelight-trace">`

  Continuing a trace between two services needs a MyTraceLight SDK with these names on both sides, or OpenTelemetry
  instrumentation that propagates W3C `traceparent` on both sides.

## 5.17.2

- First MyTraceLight version.
