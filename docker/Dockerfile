FROM debian:bookworm
ENV DEBIAN_FRONTEND=noninteractive
RUN apt update && apt install -y php && rm -rf /var/lib/apt/lists/*
COPY . /app/
WORKDIR /app
CMD [ "php", "-S", "0.0.0.0:8000" ]
